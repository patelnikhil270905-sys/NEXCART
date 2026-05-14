<?php
/** SMTPClient class allow you to connect to an SMPT server to send an email without any
    sendmail command.
    */
class SMTPClient {
	private $_debug = false;
	private $_traceFile = "./raw_commands.txt";

	protected $smtpHost = "";
	protected $smtpPort = 25;
	protected $security = false;

	protected $from = "";
	protected $user = "";
	private $_password = "";

	protected $to = null;
	protected $subject = "";
	protected $message = "";
	protected $contentType = "text/plain";
	protected $charset = "utf-8";
	private $_attachments = [];
    public $error = "";

	public function setServer($smtpHost, $smtpPort = 25, $security = false) {
		$this->smtpPort = $smtpPort;
		$this->smtpHost = $smtpHost;
		$this->security = $security;
	}

	protected $fromName = "";
	protected $fromEmail = "";

	public function setSender($fromEmail, $user, $password, $fromName = "") {
		$this->fromEmail = $fromEmail;
		$this->user = $user;
		$this->_password = $password;
		$this->fromName = $fromName;
	}

	public function setMail($to, $subject, $message, $contentType = "text/plain", $charset="utf-8") {
		if (is_array($to)) {
			$this->to = $to;
		} else {
			$this->to = explode(",", str_replace(", ", ",", str_replace(" ,", ",", $to)));
		}

		$this->subject = $subject;
		$this->message = $message;
		$this->contentType = $contentType;
		$this->charset = $charset;
	}

	public function addAttachment($filePath, $fileName) {
		if (file_exists($filePath)) {
			$this->_attachments[] = [
				'path' => $filePath,
				'name' => $fileName,
				'type' => mime_content_type($filePath) ?: 'application/octet-stream'
			];
		}
	}

	public function addRawAttachment($content, $fileName, $mimeType = 'application/pdf') {
		$this->_attachments[] = [
			'content' => $content,
			'name' => $fileName,
			'type' => $mimeType
		];
	}

	public function sendMail() {
		$socket = null;
		try {
			if ($this->_debug) {
				$socket = fopen($this->_traceFile, "w");
			} else {
                $remote_socket = ($this->security ? $this->security . "://" : "") . $this->smtpHost . ":" . $this->smtpPort;
                $context = stream_context_create([
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ]);
                $socket = @stream_socket_client($remote_socket, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
                if (!$socket) {
                    throw new Exception("Could not connect to SMTP host '$remote_socket' ($errno) ($errstr)");
                }
			}

			$this->waitForPositiveCompletionReply($socket);
			fwrite($socket, "EHLO " . gethostname() . "\r\n");
			$this->waitForPositiveCompletionReply($socket);

			if ($this->user != "" && $this->_password != "") {
				fwrite($socket, "AUTH LOGIN"."\r\n");
				$this->waitForPositiveIntermediateReply($socket);

				fwrite($socket, base64_encode($this->user)."\r\n");
				$this->waitForPositiveIntermediateReply($socket);

				fwrite($socket, base64_encode($this->_password)."\r\n");
				$this->waitForPositiveCompletionReply($socket);
			}

			fwrite($socket, "MAIL FROM: <" . $this->fromEmail . ">"."\r\n");
			$this->waitForPositiveCompletionReply($socket);

			foreach ($this->to as $email) {
				fwrite($socket, "RCPT TO: <" . trim($email) . ">" . "\r\n");
				$this->waitForPositiveCompletionReply($socket);
			}

			fwrite($socket, "DATA"."\r\n");
			$this->waitForPositiveIntermediateReply($socket);

			$boundary = md5(time());
			
			$headers = "MIME-Version: 1.0\r\n";
			$headers .= "Subject: " . $this->subject . "\r\n";
			$headers .= "To: <" . implode(">, <", $this->to) . ">\r\n";
			$from = $this->fromName ? "{$this->fromName} <{$this->fromEmail}>" : "<{$this->fromEmail}>";
			$headers .= "From: $from\r\n";
			$headers .= "Date: " . date("r") . "\r\n";
			$headers .= "Message-ID: <" . md5(time() . $this->fromEmail) . "@" . $this->smtpHost . ">\r\n";

			if (empty($this->_attachments)) {
				$headers .= "Content-Type: " . $this->contentType . "; charset=" . $this->charset . "\r\n";
				$headers .= "\r\n";
				$body = $this->message;
			} else {
				$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";
				$headers .= "\r\n";

				// HTML/Text Part
				$body = "--$boundary\r\n";
				$body .= "Content-Type: " . $this->contentType . "; charset=" . $this->charset . "\r\n";
				$body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
				$body .= $this->message . "\r\n\r\n";

				// Attachment Parts
				foreach ($this->_attachments as $attachment) {
					$content = isset($attachment['content']) ? $attachment['content'] : file_get_contents($attachment['path']);
					$content = chunk_split(base64_encode($content));
					
					$body .= "--$boundary\r\n";
					$body .= "Content-Type: " . $attachment['type'] . "; name=\"" . $attachment['name'] . "\"\r\n";
					$body .= "Content-Disposition: attachment; filename=\"" . $attachment['name'] . "\"\r\n";
					$body .= "Content-Transfer-Encoding: base64\r\n\r\n";
					$body .= $content . "\r\n";
				}
				$body .= "--$boundary--";
			}

			fwrite($socket, $headers);
			fwrite($socket, $body . "\r\n");
			fwrite($socket, "."."\r\n");
			$this->waitForPositiveCompletionReply($socket);

			fwrite($socket, "QUIT"."\r\n");
			fclose($socket);
		} catch (Exception $e) {
            $this->error = "SMTP Error: " . $e->getMessage();
            error_log($this->error);
			return false;
		}
		return true;
	}

	protected function waitForPositiveCompletionReply($socket) {
		$this->_serverRespondedAsExpected($socket, 2);
	}

	protected function waitForPositiveIntermediateReply($socket) {
		$this->_serverRespondedAsExpected($socket, 3);
	}

	private function _serverRespondedAsExpected($socket, $expectedStatusCode) {
		if ($this->_debug) return;
		$serverResponse = "";
		while (true) {
			$line = fgets($socket, 512);
			if (!$line) throw new Exception("Couldn't get mail server response.");
            $serverResponse .= $line;
			if (substr($line, 3, 1) == " ") break;
		}
		$statusCode = substr($serverResponse, 0, 3);
		if (!(is_numeric($statusCode) && (int)($statusCode / 100) == $expectedStatusCode)) {
			throw new Exception("Unexpected server response: " . trim($serverResponse));
		}
	}
}

