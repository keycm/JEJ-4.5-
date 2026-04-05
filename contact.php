<?php
// contact.php
include 'config.php';

// --- NOTIFICATION CHECK LOGIC ---
$unread_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $notif_stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    if ($notif_stmt) {
        $notif_stmt->bind_param("i", $uid);
        $notif_stmt->execute();
        $notif_stmt->bind_result($unread_count);
        $notif_stmt->fetch();
        $notif_stmt->close();
    }
}

$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Simulate a successful submission.
    if (!empty($name) && !empty($email) && !empty($message)) {
        $success_msg = "Thanks for reaching out, $name! We've received your message and our team will get back to you within 24 hours.";
    } else {
        $error_msg = "Oops! It looks like you missed a few required fields. Please fill them in and try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | JEJ Surveying Services</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800;900&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/modern.css">

    <style>
        body {
            background-color: #F7FAFC; /* Softer, friendlier background */
        }
        
        .contact-hero {
            background: linear-gradient(135deg, rgba(14, 103, 27, 0.95) 0%, rgba(28, 100, 19, 0.95) 100%), url('assets/pattern.png') center/cover;
            color: white;
            padding: 100px 20px 120px 20px;
            text-align: center;
        }
        .contact-hero h1 { 
            font-family: 'Montserrat', sans-serif; 
            font-size: 3rem; 
            margin-bottom: 15px; 
            font-weight: 800;
        }
        .contact-hero p { 
            font-size: 1.2rem; 
            opacity: 0.95; 
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
            margin-top: -60px;
            position: relative;
            z-index: 10;
            max-width: 1100px;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 45px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Interactive Info Items */
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 35px;
            transition: transform 0.3s ease;
        }
        .info-item:hover {
            transform: translateX(8px);
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: #EBF8FF;
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
            box-shadow: 0 4px 6px rgba(66, 153, 225, 0.1);
        }
        .info-text h4 { margin: 0 0 6px 0; color: #2D3748; font-family: 'Montserrat', sans-serif; font-size: 1.1rem;}
        .info-text p { margin: 0; color: #718096; line-height: 1.6; font-size: 0.95rem; }

        /* Form UI Updates */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-group { margin-bottom: 25px; }
        .form-label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #4A5568; 
            font-size: 0.9rem; 
        }
        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #EDF2F7;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            background-color: #F7FAFC;
            transition: all 0.3s ease;
            color: #2D3748;
        }
        .form-control::placeholder {
            color: #A0AEC0;
        }
        .form-control:focus { 
            outline: none; 
            border-color: var(--primary); 
            background-color: white;
            box-shadow: 0 0 0 4px rgba(66, 153, 225, 0.15); 
        }
        textarea.form-control { resize: vertical; min-height: 150px; }

        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-submit:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(66, 153, 225, 0.3);
        }

        .alert { padding: 18px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 600; display: flex; align-items: center; gap: 12px;}
        .alert-success { background: #F0FFF4; color: #276749; border: 1px solid #C6F6D5; }
        .alert-error { background: #FFF5F5; color: #C53030; border: 1px solid #FED7D7; }

        /* Social Links */
        .social-links {
            display: flex; gap: 15px; margin-top: 20px;
        }
        .social-btn {
            width: 40px; height: 40px; border-radius: 50%;
            background: #EDF2F7; color: #4A5568;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.3s ease;
        }
        .social-btn:hover {
            background: var(--primary); color: white; transform: translateY(-3px);
        }

        /* Nav styling sync */
        .notification-bell { position: relative; color: #4A5568; font-size: 20px; text-decoration: none; transition: color 0.3s ease; }
        .notification-bell:hover { color: var(--primary); }
        .notification-dot { position: absolute; top: -2px; right: -4px; width: 10px; height: 10px; background-color: #E53E3E; border-radius: 50%; border: 2px solid white; }
        .profile-link { display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; padding: 5px 10px; border-radius: 30px; transition: background 0.2s ease; }
        .profile-link:hover { background: #EDF2F7; }

        @media (max-width: 900px) {
            .contact-container { grid-template-columns: 1fr; margin-top: 30px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .contact-hero { padding: 80px 20px; }
            .contact-hero h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <nav class="nav">
        <div class="brand-wrapper">
            <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <img src="assets/logo.png" alt="JEJ Logo" style="height: 45px; width: auto; border-radius: 6px;">
                <span class="nav-brand">JEJ Surveying Services</span>
            </a>
        </div>
        
        <div class="nav-links desktop-only">
            <a href="index.php">Properties</a>
            <a href="contact.php" class="active">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if(in_array($_SESSION['role'], ['SUPER ADMIN', 'ADMIN', 'MANAGER'])): ?>
                    <a href="admin.php">Admin Panel</a>
                <?php else: ?>
                    <a href="my_reservations.php">My Reservations</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="user-menu">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div style="display:flex; align-items:center; gap:16px;">
                    <a href="notifications.php" class="notification-bell" title="Notifications">
                        <i class="fa-regular fa-bell"></i>
                        <?php if($unread_count > 0): ?>
                            <span class="notification-dot"></span>
                        <?php endif; ?>
                    </a>
                    <a href="profile.php" class="profile-link">
                        <div class="user-details" style="text-align: right;">
                            <span class="user-name" style="display: block; font-weight: 700; font-size: 14px; color: #2D3748;"><?= htmlspecialchars($_SESSION['fullname']) ?></span>
                            <span class="user-role" style="display: block; font-size: 11px; color: #718096;"><?= $_SESSION['role'] ?></span>
                        </div>
                        <div class="avatar-circle">
                            <?= strtoupper(substr($_SESSION['fullname'], 0, 1)) ?>
                        </div>
                    </a>
                    <div style="width: 1px; height: 24px; background: #E2E8F0; margin: 0 4px;"></div>
                    <a href="logout.php" style="color: #E53E3E; font-size:18px; padding: 5px;" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" style="font-weight: 700; color: var(--dark); margin-right: 20px; text-decoration: none;">Login</a>
                <a href="register.php" class="search-btn" style="padding: 10px 25px; font-size: 13px; text-decoration: none; border-radius: 30px;">Get Started</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="contact-hero">
        <h1>We'd love to hear from you!</h1>
        <p>Whether you have a question about our properties, payment terms, or want to schedule a site visit, our friendly team is ready to answer all your questions.</p>
    </header>

    <div class="container contact-container">
        
        <div class="contact-card">
            <h2 style="font-family: 'Montserrat', sans-serif; color: #2D3748; margin-top:0; margin-bottom: 35px; font-weight: 800;">Get in Touch</h2>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="info-text">
                    <h4>Visit Our Office</h4>
                    <p>123 Surveying Blvd, Realty District<br>Guagua, Pampanga, Philippines</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                <div class="info-text">
                    <h4>Email Us</h4>
                    <p>info@jejsurveying.com<br><span style="font-size: 0.85rem; color: var(--primary);">Replies within 24 hours</span></p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="info-text">
                    <h4>Call Us Directly</h4>
                    <p>+63 912 345 6789<br>(045) 123-4567</p>
                </div>
            </div>

            <hr style="border: 0; height: 1px; background: #E2E8F0; margin: 30px 0;">

            <div class="info-item" style="margin-bottom: 0;">
                <div class="info-icon" style="background: #FFF5F5; color: #E53E3E;"><i class="fa-regular fa-clock"></i></div>
                <div class="info-text">
                    <h4>Business Hours</h4>
                    <p>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 9:00 AM - 12:00 PM<br>Sunday: Closed</p>
                </div>
            </div>

            <div style="margin-top: 35px;">
                <h4 style="margin-bottom: 10px; color: #4A5568; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Connect with us</h4>
                <div class="social-links">
                    <a href="#" class="social-btn" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-btn" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-btn" title="Twitter"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>

        <div class="contact-card">
            <h2 style="font-family: 'Montserrat', sans-serif; color: #2D3748; margin-top:0; margin-bottom: 10px; font-weight: 800;">Send a Message</h2>
            <p style="color: #718096; margin-bottom: 30px; font-size: 0.95rem;">Fill out the form below and we'll get back to you as soon as possible.</p>
            
            <?php if($success_msg): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i> 
                    <?= $success_msg ?>
                </div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 1.2rem;"></i> 
                    <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Juan Dela Cruz" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="juan@example.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="E.g. Inquiry about Block 1 Lot 5">
                </div>
                
                <div class="form-group">
                    <label class="form-label">How can we help you?</label>
                    <textarea name="message" class="form-control" placeholder="Write your message or questions here..." required></textarea>
                </div>
                
                <button type="submit" class="btn-submit">
                    Send Message <i class="fa-regular fa-paper-plane"></i>
                </button>
                
                <p style="text-align: center; font-size: 0.8rem; color: #A0AEC0; margin-top: 20px;">
                    <i class="fa-solid fa-lock" style="margin-right: 5px;"></i> We respect your privacy. Your information is secure.
                </p>
            </form>
        </div>

    </div>

    <footer class="footer" style="margin-top: 80px;">
        <div style="margin-bottom: 25px;">
            <img src="assets/logo.png" alt="JEJ Logo" style="height: 60px; width: auto; border-radius: 8px; background: white; padding: 5px;">
        </div>
        <p><strong>JEJ Realty Services</strong></p>
        <p style="opacity:0.6; margin-top:10px; font-size: 14px;">Professional surveying and blueprint solutions.</p>
        <div style="margin-top: 40px; font-size: 12px; opacity: 0.4;">
            &copy; <?= date('Y') ?> All Rights Reserved.
        </div>
    </footer>
</body>
</html>