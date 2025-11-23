<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Services";
$pageDescription = "Explore our comprehensive IT services including web development, mobile apps, computer repair, school IT support, and business solutions.";
include 'includes/header.php';

// Get services from database
require_once 'database/connection.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM services ORDER BY id";
$stmt = $db->prepare($query);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4">Our Services</h1>
                <p class="lead">Complete IT Solutions for All Your Technology Needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Introduction -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Comprehensive Technology Solutions</h2>
                <p class="lead">From cutting-edge digital development to essential IT support - we provide end-to-end technology services</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                    <h4>Digital Solutions</h4>
                    <p>Modern web development, mobile applications, and digital marketing services to grow your online presence and reach new customers.</p>
                </div>
            </div>
            <div class="col-md-6 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                    <h4>IT Support Services</h4>
                    <p>Professional computer repair, networking solutions, and technical support for businesses, schools, and individuals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Digital Solutions Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Digital Solutions & Development</h2>
                <p class="lead">Modern technology services for the digital age</p>
            </div>
        </div>
        
        <div class="row">
            <?php 
            $digitalServices = array_filter($services, function($service) {
                $digitalKeywords = ['web development', 'mobile app', 'ui/ux', 'digital marketing', 'it consulting'];
                foreach ($digitalKeywords as $keyword) {
                    if (stripos($service['title'], $keyword) !== false || stripos($service['description'], $keyword) !== false) {
                        return true;
                    }
                }
                return false;
            });
            
            foreach ($digitalServices as $service): 
                $icons = [
                    'Web Development' => 'fa-laptop-code',
                    'Mobile App Development' => 'fa-mobile-alt',
                    'UI/UX Design' => 'fa-palette',
                    'Digital Marketing' => 'fa-chart-line',
                    'IT Consulting' => 'fa-chart-pie'
                ];
                $icon = $icons[$service['title']] ?? 'fa-laptop-code';
            ?>
            <div class="col-lg-6 mb-4 fade-in">
                <div class="service-card card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
                            <div class="service-icon">
                                <i class="fas <?php echo $icon; ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body d-flex flex-column h-100">
                                <h5 class="card-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($service['description']); ?></p>
                                <div class="mt-auto">
                                    <a href="contact.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- IT Support Services Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">IT Support & Technical Services</h2>
                <p class="lead">Practical computer and networking solutions for everyday needs</p>
            </div>
        </div>
        
        <div class="row">
            <?php 
            $supportServices = array_filter($services, function($service) {
                $supportKeywords = ['hardware repair', 'software installation', 'school it', 'business networking', 'application package', 'system configuration'];
                foreach ($supportKeywords as $keyword) {
                    if (stripos($service['title'], $keyword) !== false || stripos($service['description'], $keyword) !== false) {
                        return true;
                    }
                }
                return false;
            });
            
            foreach ($supportServices as $service): 
                $icons = [
                    'Computer Hardware Repair' => 'fa-tools',
                    'Software Installation & Support' => 'fa-download',
                    'School IT Support' => 'fa-school',
                    'Business Networking' => 'fa-network-wired',
                    'Application Package Solutions' => 'fa-cubes',
                    'System Configuration & Setup' => 'fa-cog'
                ];
                $icon = $icons[$service['title']] ?? 'fa-tools';
            ?>
            <div class="col-lg-6 mb-4 fade-in">
                <div class="service-card card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
                            <div class="service-icon">
                                <i class="fas <?php echo $icon; ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body d-flex flex-column h-100">
                                <h5 class="card-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($service['description']); ?></p>
                                <div class="mt-auto">
                                    <a href="contact.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary">Get Support</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Service Categories Overview -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Service Categories</h2>
                <p class="lead">Comprehensive solutions across all technology domains</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100 text-center">
                    <div class="about-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4>Digital Development</h4>
                    <p>Modern websites, mobile applications, and digital platforms that help businesses grow and reach new customers online.</p>
                    <ul class="list-unstyled mt-3 text-start">
                        <li><i class="fas fa-check text-primary me-2"></i>Responsive Web Design</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Mobile App Development</li>
                        <li><i class="fas fa-check text-primary me-2"></i>UI/UX Design</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Digital Marketing</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100 text-center">
                    <div class="about-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4>Technical Support</h4>
                    <p>Computer repair, software installation, and hardware maintenance services for individuals and businesses.</p>
                    <ul class="list-unstyled mt-3 text-start">
                        <li><i class="fas fa-check text-primary me-2"></i>Hardware Diagnostics & Repair</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Software Installation</li>
                        <li><i class="fas fa-check text-primary me-2"></i>System Upgrades</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Virus Removal</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100 text-center">
                    <div class="about-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h4>Business & Education</h4>
                    <p>Networking solutions, IT consulting, and educational support services for organizations and learning institutions.</p>
                    <ul class="list-unstyled mt-3 text-start">
                        <li><i class="fas fa-check text-primary me-2"></i>Business Networking</li>
                        <li><i class="fas fa-check text-primary me-2"></i>School IT Support</li>
                        <li><i class="fas fa-check text-primary me-2"></i>IT Consulting</li>
                        <li><i class="fas fa-check text-primary me-2"></i>System Configuration</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Service Process</h2>
                <p class="lead">How we deliver exceptional results across all our services</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center">
                    <div class="process-step bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <span class="h4 mb-0">1</span>
                    </div>
                    <h5>Consultation & Assessment</h5>
                    <p>We discuss your needs, assess your current setup, and understand your goals and requirements.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center">
                    <div class="process-step bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <span class="h4 mb-0">2</span>
                    </div>
                    <h5>Planning & Proposal</h5>
                    <p>We create a detailed plan with timelines, costs, and deliverables tailored to your specific needs.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center">
                    <div class="process-step bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <span class="h4 mb-0">3</span>
                    </div>
                    <h5>Implementation</h5>
                    <p>Our team executes the solution using the latest technologies and best practices in the industry.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center">
                    <div class="process-step bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                        <span class="h4 mb-0">4</span>
                    </div>
                    <h5>Support & Maintenance</h5>
                    <p>We provide ongoing support, maintenance, and updates to ensure your solution continues to perform.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Why Choose Our Comprehensive Services?</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5>One-Stop Solution</h5>
                        <p>Get all your technology needs met by one team - from website development to computer repair and everything in between.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5>Youth-Driven Innovation</h5>
                        <p>Benefit from fresh perspectives, modern approaches, and up-to-date knowledge of the latest technologies.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5>Cost-Effective Solutions</h5>
                        <p>Get professional services at competitive prices without compromising on quality or reliability.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-primary fa-2x me-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5>Ongoing Support</h5>
                        <p>We provide continuous support and maintenance to ensure your technology solutions remain effective and up-to-date.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-12 fade-in">
                <h2 class="mb-4">Ready to Get Started?</h2>
                <p class="lead mb-4">Whether you need a new website, mobile app, computer repair, or IT support - we have the comprehensive solutions for you</p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="contact.php" class="btn btn-light btn-lg">Get Free Consultation</a>
                    <a href="tel:+15551234567" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                </div>
                <p class="mt-3 mb-0">Or email us at: <a href="mailto:contact@primetech.com" class="text-white">contact@primetech.com</a></p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>