<?php
// profile.php
require_once 'config/init.php';
require_once 'includes/loyalty_helper.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Loyalty Info
$tier = get_loyalty_tier($user['loyalty_points'] ?? 0);
$progress = get_next_tier_progress($user['loyalty_points'] ?? 0);


// Tab Logic
$allowed_tabs = ['dashboard', 'addresses', 'password'];
$tab = $_GET['tab'] ?? 'dashboard';
if (!in_array($tab, $allowed_tabs)) $tab = 'dashboard';

// Fetch Stats
$order_count = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$order_count->execute([$user_id]);
$total_orders = $order_count->fetchColumn();

$wish_count = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$wish_count->execute([$user_id]);
$total_wishlist = $wish_count->fetchColumn();

// Fetch Addresses
$stmt_addr = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC");
$stmt_addr->execute([$user_id]);
$addresses = $stmt_addr->fetchAll();

// Handle Profile Update
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/profiles/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $img_name = $user_id . "_" . time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $img_name;
        
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?")->execute([$img_name, $user_id]);
            $user['profile_pic'] = $img_name;
        }
    }

    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
    if ($stmt->execute([$full_name, $email, $user_id])) {
        $_SESSION['user_name'] = $full_name;
        $message = "Your identity has been updated.";
        $user['full_name'] = $full_name;
        $user['email'] = $email;
    }
}

include 'includes/header.php';
?>

<div class="container" style="padding: var(--space-md) 0;">
    <div class="dashboard-grid">
        
        <!-- Sidebar Navigation -->
        <aside style="background: var(--glass-bg); backdrop-filter: blur(10px); border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); position: sticky; top: 120px; overflow: hidden; box-shadow: var(--shadow-lg);">
            <div style="padding: 30px; display: flex; align-items: center; gap: 20px; background: rgba(99, 102, 241, 0.03); border-bottom: 1px solid var(--border-color);">
                <div style="width: 65px; height: 65px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(99,102,241,0.2); overflow: hidden; border: 3px solid white;">
                    <?php if (!empty($user['profile_pic'])): ?>
                        <img src="uploads/profiles/<?php echo $user['profile_pic']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <div>
                    <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 800;  letter-spacing: 1px;">Member</span>
                    <div style="font-weight: 800; font-size: 1.1rem; color: var(--text-color);"><?php echo htmlspecialchars($user['full_name']); ?></div>
                </div>
            </div>

            <div style="padding: 20px 0;">
                <a href="profile.php?tab=dashboard" class="sidebar-link-modern <?php echo $tab == 'dashboard' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house-user"></i> Dashboard
                </a>

                <a href="my_orders.php" class="sidebar-link-modern">
                    <i class="fa-solid fa-gem"></i> My Portfolio <span style="background: var(--primary-color); color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem; margin-left: auto; font-weight: 800;"><?php echo $total_orders; ?></span>
                </a>

                <div style="margin: 15px 25px 5px; font-size: 0.7rem; font-weight: 800; color: var(--text-muted);  letter-spacing: 1.5px;">Identity Management</div>
                
                <a href="profile.php?tab=dashboard" class="sidebar-link-modern <?php echo $tab == 'dashboard' ? 'active' : ''; ?>" style="padding-left: 45px; font-size: 0.9rem;">Profile Details</a>
                <a href="profile.php?tab=addresses" class="sidebar-link-modern <?php echo $tab == 'addresses' ? 'active' : ''; ?>" style="padding-left: 45px; font-size: 0.9rem;">Saved Locations</a>
                <a href="profile.php?tab=password" class="sidebar-link-modern <?php echo $tab == 'password' ? 'active' : ''; ?>" style="padding-left: 45px; font-size: 0.9rem;">Security Access</a>

                <a href="wishlist.php" class="sidebar-link-modern" style="margin-top: 15px;">
                    <i class="fa-solid fa-heart" style="color: #ff4343;"></i> Curated Picks <span style="background: #fee2e2; color: #ef4444; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem; margin-left: auto; font-weight: 800;"><?php echo $total_wishlist; ?></span>
                </a>

                <a href="logout.php" class="sidebar-link-modern" style="color: #ef4444; margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <i class="fa-solid fa-power-off"></i> Terminate Session
                </a>
            </div>
        </aside>

<style>
@media (max-width: 1024px) {
    aside { position: relative !important; top: 0 !important; }
}
</style>

        <!-- Main Workspace -->
        <main style="background: var(--glass-bg); backdrop-filter: blur(10px); border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); overflow: hidden; box-shadow: var(--shadow-md);">
            
            <?php if ($tab === 'dashboard'): ?>
                <!-- Executive Dashboard -->
                <div style="padding: 40px; background: rgba(99, 102, 241, 0.02); border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
                        <div>
                            <h2 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0;">Identity <span class="gradient-text">Overview</span></h2>
                            <p style="color: var(--text-muted); margin-top: 5px; font-weight: 600;">Manage your profile and track acquisitions.</p>
                        </div>
                        <button id="editToggle" class="btn btn-outline" style="width: auto; padding: 10px 25px;"><i class="fa-solid fa-pen-nib"></i> EDIT IDENTITY</button>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                        <div class="luxury-stat-card">
                            <div class="icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-color);"><i class="fa-solid fa-receipt"></i></div>
                            <div>
                                <div class="val"><?php echo $total_orders; ?></div>
                                <div class="lab">Acquisitions</div>
                            </div>
                        </div>
                        <div class="luxury-stat-card">
                            <div class="icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;"><i class="fa-solid fa-gem"></i></div>
                            <div>
                                <div class="val"><?php echo $user['loyalty_points'] ?? 0; ?></div>
                                <div class="lab">Elite Points</div>
                            </div>
                        </div>
                        <div class="luxury-stat-card">
                            <div class="icon" style="background: <?php echo $tier['bg']; ?>; color: <?php echo $tier['color']; ?>;"><i class="fa-solid <?php echo $tier['icon']; ?>"></i></div>
                            <div>
                                <div class="val" style="color: <?php echo $tier['color']; ?>;"><?php echo $tier['name']; ?></div>
                                <div class="lab">Status Tier</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tier Progress -->
                    <?php if ($progress['next_tier'] !== 'MAXED'): ?>
                    <div style="margin-top: 35px; padding: 25px; background: rgba(255,255,255,0.3); border: 1px solid var(--border-color); border-radius: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-size: 0.8rem; font-weight: 850; color: var(--text-color); letter-spacing: 1px; ">
                                Progress to <span class="gradient-text"><?php echo $progress['next_tier']; ?></span>
                            </span>
                            <span style="font-size: 0.8rem; font-weight: 800; color: var(--text-muted);"><?php echo $progress['points_needed']; ?> points to go</span>
                        </div>
                        <div style="width: 100%; height: 8px; background: var(--bg-color); border-radius: 10px; overflow: hidden;">
                            <div style="width: <?php echo $progress['percent']; ?>%; height: 100%; background: var(--primary-gradient); border-radius: 10px; transition: 1s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div style="padding: 45px;">
                    <form action="profile.php" method="POST" id="profileForm" enctype="multipart/form-data">
                        <div id="profilePicUpload" style="display: none; margin-bottom: 40px; align-items: center; gap: 30px; padding: 25px; background: rgba(99,102,241,0.03); border-radius: 20px; border: 1px dashed var(--primary-color);">
                            <div style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 3px solid white; box-shadow: var(--shadow-md);">
                                <?php if (!empty($user['profile_pic'])): ?>
                                    <img id="picPreview" src="uploads/profiles/<?php echo $user['profile_pic']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;"><i class="fa-solid fa-camera"></i></div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted);  margin-bottom: 10px; display: block;">Portrait Update</label>
                                <input type="file" name="profile_pic" accept="image/*" onchange="previewImage(this)" style="font-size: 0.85rem; color: var(--text-muted);">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                            <div class="modern-input-group">
                                <label>Full Legal Name</label>
                                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required readonly>
                            </div>
                            <div class="modern-input-group disabled">
                                <label>Verified Network</label>
                                <input type="text" value="+91 9876543210" disabled>
                            </div>
                        </div>
                        
                        <div class="modern-input-group" style="margin-bottom: 40px;">
                            <label>Electronic Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                        </div>

                        <div id="actionBtns" style="display: none; gap: 20px;">
                            <button type="submit" name="update_profile" class="btn btn-primary" style="padding: 15px 45px;">SECURE IDENTITY</button>
                            <button type="button" id="cancelEdit" class="btn btn-outline" style="padding: 15px 45px;">DISCARD</button>
                        </div>
                    </form>
                </div>

            <?php elseif ($tab === 'addresses'): ?>
                <!-- Locations Management -->
                <div style="padding: 40px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                        <div>
                            <h2 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0;">Secured <span class="gradient-text">Locations</span></h2>
                            <p style="color: var(--text-muted); margin-top: 5px; font-weight: 600;">Manage your exclusive transit destinations.</p>
                        </div>
                        <button onclick="toggleAddressForm()" class="btn btn-primary" style="width: auto; padding: 12px 30px;"><i class="fa-solid fa-plus"></i> NEW LOCATION</button>
                    </div>

                    <div id="addressForm" style="display: none; background: rgba(99,102,241,0.02); border: 1px solid var(--border-color); padding: 35px; border-radius: var(--border-radius-lg); margin-bottom: 40px; animation: slideDown 0.4s forwards;">
                        <form id="newAddressForm">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                                <div class="modern-input-group"><label>Recipient</label><input type="text" name="full_name" required></div>
                                <div class="modern-input-group"><label>Direct Line</label><input type="text" name="phone" required></div>
                            </div>
                            <div class="modern-input-group" style="margin-bottom: 25px;">
                                <label>Vantage Point (Address)</label>
                                <textarea name="address_line1" required style="height: 100px; padding-top: 15px;"></textarea>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                                <div class="modern-input-group"><label>Metropolis</label><input type="text" name="city" required></div>
                                <div class="modern-input-group"><label>Province</label><input type="text" name="state" required></div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div class="modern-input-group" style="width: 200px;"><label>Pincode</label><input type="text" name="pincode" required></div>
                                <label style="display: flex; align-items: center; gap: 12px; font-weight: 700; cursor: pointer; font-size: 0.9rem; color: var(--text-color);">
                                    <input type="checkbox" name="is_default" style="width: 20px; height: 20px; accent-color: var(--primary-color);"> Set as default destination
                                </label>
                            </div>
                            <div style="display: flex; gap: 20px; margin-top: 35px;">
                                <button type="submit" class="btn btn-primary" style="padding: 15px 45px;">AUTHORIZE LOCATION</button>
                                <button type="button" onclick="toggleAddressForm()" class="btn btn-outline" style="padding: 15px 45px;">ABORT</button>
                            </div>
                        </form>
                    </div>

                    <div style="display: grid; gap: 25px;">
                        <?php if (empty($addresses)): ?>
                            <div style="text-align: center; padding: 80px 40px; background: rgba(99,102,241,0.02); border-radius: var(--border-radius-lg);">
                                <i class="fa-solid fa-map-location-dot" style="font-size: 4rem; color: var(--border-color); margin-bottom: 25px;"></i>
                                <h3 style="color: var(--text-color);">No locations recorded</h3>
                                <p style="color: var(--text-muted);">Initiate your first transit coordination by adding a location.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="luxury-addr-card <?php echo $addr['is_default'] ? 'default' : ''; ?>">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                        <div>
                                            <div style="font-weight: 800; font-size: 1.1rem; color: var(--text-color); display: flex; align-items: center; gap: 15px;">
                                                <?php echo htmlspecialchars($addr['full_name']); ?>
                                                <?php if ($addr['is_default']): ?>
                                                    <span style="background: var(--primary-gradient); color: white; padding: 4px 12px; font-size: 0.65rem; border-radius: 50px; ">Primary</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="color: var(--primary-color); font-weight: 700; margin-top: 5px; font-size: 0.9rem;"><?php echo htmlspecialchars($addr['phone']); ?></div>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <?php if (!$addr['is_default']): ?>
                                                <button onclick="setAddressDefault(<?php echo $addr['id']; ?>)" class="icon-btn" title="Set Default"><i class="fa-solid fa-star"></i></button>
                                            <?php endif; ?>
                                            <button onclick="deleteAddress(<?php echo $addr['id']; ?>)" class="icon-btn delete" title="Remove"><i class="fa-solid fa-trash-can"></i></button>
                                        </div>
                                    </div>
                                    <p style="color: var(--text-muted); line-height: 1.8; font-weight: 600;">
                                        <?php echo htmlspecialchars($addr['address_line1']); ?><br>
                                        <?php echo htmlspecialchars($addr['city']); ?>, <?php echo htmlspecialchars($addr['state']); ?> — <strong style="color: var(--text-color);"><?php echo htmlspecialchars($addr['pincode']); ?></strong>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            <?php elseif ($tab === 'password'): ?>
                <!-- Security Access -->
                <div style="padding: 40px;">
                    <div style="margin-bottom: 40px;">
                        <h2 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0;">Security <span class="gradient-text">Parameters</span></h2>
                        <p style="color: var(--text-muted); margin-top: 5px; font-weight: 600;">Update your authentication credentials.</p>
                    </div>

                    <form action="profile.php?tab=password" method="POST" style="max-width: 450px;">
                        <div class="modern-input-group" style="margin-bottom: 25px;">
                            <label>Current Credentials</label>
                            <input type="password" name="current_password" required placeholder="••••••••">
                        </div>
                        <div class="modern-input-group" style="margin-bottom: 25px;">
                            <label>New Passcode</label>
                            <input type="password" name="new_password" required placeholder="••••••••">
                        </div>
                        <div class="modern-input-group" style="margin-bottom: 40px;">
                            <label>Confirm Passcode</label>
                            <input type="password" name="confirm_password" required placeholder="••••••••">
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary" style="padding: 15px 45px; width: 100%;">AUTHORIZE UPDATES</button>
                    </form>
                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<style>
.sidebar-link-modern { display: flex; align-items: center; gap: 15px; padding: 15px 25px; text-decoration: none; color: var(--text-color); font-weight: 700; font-size: 0.95rem; border-left: 4px solid transparent; transition: 0.3s; }
.sidebar-link-modern i { font-size: 1.1rem; width: 20px; text-align: center; color: var(--text-muted); transition: 0.3s; }
.sidebar-link-modern:hover { background: rgba(99, 102, 241, 0.05); color: var(--primary-color); }
.sidebar-link-modern:hover i { color: var(--primary-color); }
.sidebar-link-modern.active { background: rgba(99, 102, 241, 0.08); color: var(--primary-color); border-left-color: var(--primary-color); }
.sidebar-link-modern.active i { color: var(--primary-color); }

.luxury-stat-card { background: var(--container-bg); padding: 25px; border-radius: 20px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 20px; transition: 0.3s; box-shadow: var(--shadow-sm); }
.luxury-stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); border-color: var(--primary-color); }
.luxury-stat-card .icon { width: 55px; height: 55px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
.luxury-stat-card .val { font-size: 1.6rem; font-weight: 800; color: var(--text-color); line-height: 1; }
.luxury-stat-card .lab { font-size: 0.75rem; color: var(--text-muted); font-weight: 800;  letter-spacing: 1px; margin-top: 4px; }

.modern-input-group { display: flex; flex-direction: column; gap: 10px; }
.modern-input-group label { font-size: 0.75rem; font-weight: 800; color: var(--text-muted);  letter-spacing: 1px; }
.modern-input-group input, .modern-input-group textarea { width: 100%; padding: 15px 20px; border: 1.5px solid var(--border-color); border-radius: 12px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg); }
.modern-input-group input:focus, .modern-input-group textarea:focus { border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(99,102,241,0.05); }
.modern-input-group input:read-only { background: rgba(248, 250, 252, 0.5); cursor: default; }
body.dark-mode .modern-input-group input:read-only { background: rgba(255,255,255,0.02); }
.modern-input-group.disabled input { background: var(--bg-color); color: #94a3b8; cursor: not-allowed; }

.luxury-addr-card { background: var(--container-bg); padding: 30px; border-radius: 20px; border: 1px solid var(--border-color); transition: 0.3s; position: relative; }
.luxury-addr-card:hover { border-color: var(--primary-color); box-shadow: var(--shadow-md); }
.luxury-addr-card.default { border-left: 6px solid var(--primary-color); background: rgba(99,102,241,0.01); }
.icon-btn { width: 35px; height: 35px; border-radius: 10px; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; transition: 0.3s; }
.icon-btn:hover { background: var(--primary-color); color: white; }
.icon-btn.delete:hover { background: #ef4444; color: white; }

@keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<script>
document.getElementById('editToggle')?.addEventListener('click', function() {
    this.style.display = 'none';
    document.getElementById('actionBtns').style.display = 'flex';
    document.getElementById('profilePicUpload').style.display = 'flex';
    document.querySelectorAll('.modern-input-group:not(.disabled) input').forEach(input => {
        input.readOnly = false;
        input.style.borderColor = 'var(--primary-color)';
    });
});

document.getElementById('cancelEdit')?.addEventListener('click', function() {
    location.reload();
});

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('picPreview');
            preview.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleAddressForm() {
    const form = document.getElementById('addressForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

document.getElementById('newAddressForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'add');
    fetch('ajax_address.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        showToast(data.message, data.status);
        if (data.status === 'success') setTimeout(() => location.reload(), 800);
    });
});

function deleteAddress(id) {
    if (!confirm('Abort this location authorization?')) return;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    fetch('ajax_address.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        showToast(data.message, data.status);
        if (data.status === 'success') setTimeout(() => location.reload(), 800);
    });
}

function setAddressDefault(id) {
    const formData = new FormData();
    formData.append('action', 'set_default');
    formData.append('id', id);
    fetch('ajax_address.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        showToast(data.message, data.status);
        if (data.status === 'success') setTimeout(() => location.reload(), 800);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
