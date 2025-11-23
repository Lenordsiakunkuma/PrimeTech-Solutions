<?php
$pageTitle = "Contact Us";
$pageDescription = "Get in touch with PrimeTech Solutions for your IT project needs. We provide web development, mobile apps, and digital solutions.";
include 'includes/header.php';

// Get services for dropdown
require_once 'database/connection.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT title FROM services ORDER BY title";
$stmt = $db->prepare($query);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $service = trim($_POST['service']);
    $message = trim($_POST['message']);
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        // Insert into database
        $query = "INSERT INTO contact_messages (name, email, phone, service, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$name, $email, $phone, $service, $message])) {
            $successMessage = 'Thank you for your message! We will get back to you within 24 hours.';
            
            // Clear form fields
            $_POST = [];
        } else {
            $errorMessage = 'Sorry, there was an error sending your message. Please try again.';
        }
    } else {
        $errorMessage = 'Please fix the following errors: ' . implode(', ', $errors);
    }
}
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4">Contact Us</h1>
                <p class="lead">Let's discuss how we can help with your IT project</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0 fade-in">
                <div class="contact-form">
                    <h3 class="mb-4">Send us a Message</h3>
                    
                    <?php if ($successMessage): ?>
                    <div class="alert alert-success"><?php echo $successMessage; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($errorMessage): ?>
                    <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="service" class="form-label">Service Interested In</label>
                                    <select class="form-control" id="service" name="service">
                                        <option value="">Select a service</option>
                                        <?php foreach ($services as $service): ?>
                                        <option value="<?php echo htmlspecialchars($service); ?>" 
                                                <?php echo (isset($_POST['service']) && $_POST['service'] === $service) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($service); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" 
                                      required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg mt-3">Send Message</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in">
                <div class="contact-info">
                    <h3 class="mb-4">Get in Touch</h3>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-primary me-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5>Our Office</h5>
                                <p>123 Tech Street<br>Digital City, DC 12345</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone text-primary me-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5>Phone</h5>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope text-primary me-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5>Email</h5>
                                <p>contact@primetech.com</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-primary me-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5>Business Hours</h5>
                                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 2:00 PM</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="social-links mt-4">
                        <h5 class="mb-3">Follow Us</h5>
                        <a href="#" class="btn btn-outline-primary me-2 mb-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary me-2 mb-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary me-2 mb-2">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary me-2 mb-2">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="map-container" style="height: 400px;">
                    <!-- Replace with actual Google Maps embed -->
                    <div class="bg-secondary h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                            <h4>Interactive Map</h4>
                            <p>Google Maps integration would go here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>