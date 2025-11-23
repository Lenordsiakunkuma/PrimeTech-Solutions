<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Home";
$pageDescription = "Professional youth-driven IT team offering web development, mobile apps, computer repair, school IT support, and business solutions.";
include 'includes/header.php';
?>

<!-- Enhanced Hero Slider Section -->
<section class="hero-slider">
    <!-- Slide 1: Web Development -->
    <div class="hero-slide active" style="background-image: url('./assets/images/student-study.jpg');">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-lg-6">
                    <div class="hero-content slide-in-left">
                        <span class="hero-badge">Digital Innovation</span>
                        <h1 class="hero-title">Build Your Digital Presence With Modern Web Solutions</h1>
                        <p class="hero-subtitle">Custom websites, e-commerce platforms, and web applications that drive business growth and engage your audience effectively.</p>
                        
                        <div class="hero-features">
                            <span class="hero-feature">🚀 Responsive Design</span>
                            <span class="hero-feature">⚡ Fast Performance</span>
                            <span class="hero-feature">🔒 Secure & Scalable</span>
                            <span class="hero-feature">📱 Mobile Optimized</span>
                        </div>
                        
                        <div class="hero-buttons">
                            <a href="contact.php?service=Web+Development" class="btn btn-primary btn-lg me-3">Start Web Project</a>
                            <a href="services.php" class="btn btn-outline-light btn-lg">View Portfolio</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center slide-in-right">
                        <div class="hero-placeholder">
                            <i class="fas fa-laptop-code fa-6x mb-3"></i>
                            <h4>Web Development Excellence</h4>
                            <p class="mt-2">Frontend • Backend • E-commerce • CMS • APIs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Mobile App Development -->
    <div class="hero-slide" style="background-image: url('./assets/images/student-study1.png');">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge">Mobile First</span>
                        <h1 class="hero-title">Transform Your Ideas Into Powerful Mobile Applications</h1>
                        <p class="hero-subtitle">Native and cross-platform mobile apps that provide seamless user experiences across iOS and Android devices.</p>
                        
                        <div class="hero-features">
                            <span class="hero-feature">📱 iOS & Android</span>
                            <span class="hero-feature">🔄 Cross-Platform</span>
                            <span class="hero-feature">🎨 Modern UI/UX</span>
                            <span class="hero-feature">⚡ High Performance</span>
                        </div>
                        
                        <div class="hero-buttons">
                            <a href="contact.php?service=Mobile+App+Development" class="btn btn-primary btn-lg me-3">Build Your App</a>
                            <a href="services.php" class="btn btn-outline-light btn-lg">App Services</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <div class="hero-placeholder">
                            <i class="fas fa-mobile-alt fa-6x mb-3"></i>
                            <h4>Mobile App Development</h4>
                            <p class="mt-2">React Native • Flutter • iOS • Android • Progressive Web Apps</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: IT Support & Repair -->
    <div class="hero-slide" style="background-image: url('./assets/images/think.png');">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge">Technical Support</span>
                        <h1 class="hero-title">Reliable IT Support & Computer Repair Services</h1>
                        <p class="hero-subtitle">Comprehensive hardware repair, software installation, and technical support for businesses, schools, and individuals.</p>
                        
                        <div class="hero-features">
                            <span class="hero-feature">🔧 Hardware Repair</span>
                            <span class="hero-feature">🛡️ Virus Removal</span>
                            <span class="hero-feature">⚙️ System Setup</span>
                            <span class="hero-feature">📚 School IT Support</span>
                        </div>
                        
                        <div class="hero-buttons">
                            <a href="contact.php?service=Computer+Hardware+Repair" class="btn btn-primary btn-lg me-3">Get IT Support</a>
                            <a href="services.php" class="btn btn-outline-light btn-lg">IT Services</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <div class="hero-placeholder">
                            <i class="fas fa-tools fa-6x mb-3"></i>
                            <h4>IT Support & Repair</h4>
                            <p class="mt-2">Diagnostics • Repairs • Maintenance • Support • Training</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Business Solutions -->
    <div class="hero-slide" style="background-image: url('./assets/images/ITC2.jpg');">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge">Business Growth</span>
                        <h1 class="hero-title">Complete Business Technology Solutions</h1>
                        <p class="hero-subtitle">End-to-end IT services including networking, digital marketing, consulting, and custom software solutions for business growth.</p>
                        
                        <div class="hero-features">
                            <span class="hero-feature">🌐 Business Networking</span>
                            <span class="hero-feature">📊 Digital Marketing</span>
                            <span class="hero-feature">💼 IT Consulting</span>
                            <span class="hero-feature">🚀 Growth Solutions</span>
                        </div>
                        
                        <div class="hero-buttons">
                            <a href="contact.php?service=IT+Consulting" class="btn btn-primary btn-lg me-3">Business Solutions</a>
                            <a href="services.php" class="btn btn-outline-light btn-lg">All Services</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <div class="hero-placeholder">
                            <i class="fas fa-briefcase fa-6x mb-3"></i>
                            <h4>Business Technology</h4>
                            <p class="mt-2">Networking • Consulting • Software • Marketing • Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slider Controls -->
    <div class="slider-controls">
        <button class="slider-dot active" data-slide="0"></button>
        <button class="slider-dot" data-slide="1"></button>
        <button class="slider-dot" data-slide="2"></button>
        <button class="slider-dot" data-slide="3"></button>
    </div>
</section>

<!-- Quick Stats Bar -->
<section class="bg-primary text-white py-4">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3 mb-md-0">
                <div class="stat-item">
                    <h3 class="mb-1">50+</h3>
                    <p class="mb-0 small">Projects Completed</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 mb-md-0">
                <div class="stat-item">
                    <h3 class="mb-1">100%</h3>
                    <p class="mb-0 small">Client Satisfaction</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h3 class="mb-1">24/7</h3>
                    <p class="mb-0 small">Support Available</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h3 class="mb-1">360°</h3>
                    <p class="mb-0 small">IT Solutions</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Comprehensive Services</h2>
                <p class="lead">Complete technology solutions for all your digital and IT needs</p>
            </div>
        </div>
        <div class="row">
            <?php
            // Get services from database
            require_once 'database/connection.php';
            $database = new Database();
            $db = $database->getConnection();
            
            $query = "SELECT * FROM services ORDER BY id LIMIT 6";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $icons = [
                    'Web Development' => 'fa-laptop-code',
                    'Mobile App Development' => 'fa-mobile-alt',
                    'UI/UX Design' => 'fa-palette',
                    'Digital Marketing' => 'fa-chart-line',
                    'IT Consulting' => 'fa-chart-pie',
                    'Computer Hardware Repair' => 'fa-tools',
                    'Software Installation & Support' => 'fa-download',
                    'School IT Support' => 'fa-school',
                    'Business Networking' => 'fa-network-wired',
                    'Application Package Solutions' => 'fa-cubes',
                    'System Configuration & Setup' => 'fa-cog'
                ];
                
                $icon = $icons[$row['title']] ?? 'fa-laptop-code';
                
                echo '
                <div class="col-md-4 mb-4 fade-in">
                    <div class="service-card card h-100 p-4">
                        <div class="service-icon mx-auto">
                            <i class="fas ' . $icon . '"></i>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>
                            <p class="card-text">' . htmlspecialchars(substr($row['description'], 0, 100)) . '...</p>
                            <a href="services.php" class="btn btn-outline-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="services.php" class="btn btn-primary">View All Services</a>
            </div>
        </div>
    </div>
</section>

<!-- Service Categories Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Service Categories</h2>
                <p class="lead">Comprehensive solutions across all technology domains</p>
            </div>
        </div>
        
        <!-- Digital Solutions -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h3 class="text-primary mb-3">Digital Solutions & Development</h3>
                <p class="lead">Modern web and mobile technology services</p>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h5>Web Development</h5>
                    <p class="small">Responsive websites, web applications, and e-commerce solutions</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5>Mobile Apps</h5>
                    <p class="small">iOS and Android applications using modern cross-platform frameworks</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h5>UI/UX Design</h5>
                    <p class="small">User-centered design creating intuitive and engaging interfaces</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Digital Marketing</h5>
                    <p class="small">SEO, social media, and content strategies to grow your online presence</p>
                </div>
            </div>
        </div>

        <!-- IT Support Services -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h3 class="text-primary mb-3">IT Support & Technical Services</h3>
                <p class="lead">Practical computer and networking solutions</p>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h5>Hardware Repair</h5>
                    <p class="small">Computer diagnostics, repairs, and system upgrades for all devices</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-school"></i>
                    </div>
                    <h5>School IT Support</h5>
                    <p class="small">Lab setup, educational software, and teaching technology support</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h5>Business Networking</h5>
                    <p class="small">Company networks, system configuration, and IT infrastructure</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who We Serve Section -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title text-white">Who We Serve</h2>
                <p class="lead">Professional IT support across all sectors</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-building"></i>
                    </div>
                    <h4>Businesses & Companies</h4>
                    <p>Web development, mobile apps, digital marketing, networking solutions, and IT consulting for business growth and efficiency.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check me-2"></i>Website Development</li>
                        <li><i class="fas fa-check me-2"></i>Business Apps</li>
                        <li><i class="fas fa-check me-2"></i>Network Setup</li>
                        <li><i class="fas fa-check me-2"></i>IT Consulting</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-school"></i>
                    </div>
                    <h4>Schools & Education</h4>
                    <p>Computer lab setup, educational software, teaching support, and ongoing IT maintenance for learning institutions.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check me-2"></i>Computer Lab Setup</li>
                        <li><i class="fas fa-check me-2"></i>Teaching Support</li>
                        <li><i class="fas fa-check me-2"></i>Software Installation</li>
                        <li><i class="fas fa-check me-2"></i>Maintenance</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="service-icon mx-auto mb-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>General Public</h4>
                    <p>Computer repair, software installation, hardware diagnostics, and personal IT support for individuals and families.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check me-2"></i>Computer Repair</li>
                        <li><i class="fas fa-check me-2"></i>Software Setup</li>
                        <li><i class="fas fa-check me-2"></i>Virus Removal</li>
                        <li><i class="fas fa-check me-2"></i>Tech Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 fade-in">
                <h2 class="section-title">Why Choose Our Comprehensive Team?</h2>
                <p class="mb-4">We're not just another IT service provider. We're a versatile team of young professionals offering both cutting-edge digital solutions and essential IT support services.</p>
                
                <div class="about-features">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-bolt text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Full-Service Solutions</h5>
                            <p class="mb-0">From website development to computer repair - we handle all your technology needs</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-lightbulb text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Innovative & Practical</h5>
                            <p class="mb-0">Combine modern digital solutions with reliable, practical IT support</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-headset text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Dedicated Support</h5>
                            <p class="mb-0">Ongoing maintenance and support for all our solutions and services</p>
                        </div>
                    </div>
                </div>
                
                <a href="about.php" class="btn btn-primary mt-3">Learn About Our Team</a>
            </div>
            <div class="col-lg-6 fade-in">
                <div class="about-placeholder">
                    <i class="fas fa-rocket fa-4x mb-3"></i>
                    <h4>Versatile Expertise</h4>
                    <p>Combining digital innovation with practical IT solutions</p>
                    <div class="mt-4">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <h5 class="text-primary">Digital Solutions</h5>
                                <small>Websites, Apps, Design</small>
                            </div>
                            <div class="col-6 mb-3">
                                <h5 class="text-primary">IT Support</h5>
                                <small>Repair, Networking, Setup</small>
                            </div>
                            <div class="col-6">
                                <h5 class="text-primary">Business Growth</h5>
                                <small>Consulting & Strategy</small>
                            </div>
                            <div class="col-6">
                                <h5 class="text-primary">Education Support</h5>
                                <small>Schools & Learning</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Group Mission Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 fade-in">
                <div class="about-placeholder">
                    <i class="fas fa-users fa-4x mb-3"></i>
                    <h4>Team Collaboration</h4>
                    <p>Working together across all service domains</p>
                    <div class="mt-3">
                        <span class="badge bg-primary me-1 mb-1">Web Developers</span>
                        <span class="badge bg-primary me-1 mb-1">Mobile Developers</span>
                        <span class="badge bg-primary me-1 mb-1">IT Technicians</span>
                        <span class="badge bg-primary me-1 mb-1">Designers</span>
                        <span class="badge bg-primary me-1 mb-1">Support Specialists</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <h2 class="section-title">Our Group Mission</h2>
                <p class="mb-4">We formed this team to provide comprehensive IT services while building our skills and creating sustainable business opportunities across all technology domains.</p>
                
                <div class="about-features">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-laptop-code text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Digital Innovation</h5>
                            <p class="mb-0">Develop modern websites, mobile apps, and digital solutions</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-tools text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Practical IT Support</h5>
                            <p class="mb-0">Provide computer repair, networking, and technical services</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-handshake text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Community Service</h5>
                            <p class="mb-0">Support schools, businesses, and individuals with reliable technology solutions</p>
                        </div>
                    </div>
                </div>
                
                <a href="contact.php" class="btn btn-outline-primary mt-3">Join Our Mission</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding">
    <div class="container">
        <div class="row text-center">
            <div class="col-12 fade-in">
                <h2 class="mb-4">Ready to Transform Your Technology?</h2>
                <p class="lead mb-4">Whether you need a new website, mobile app, computer repair, or school IT support - we have the comprehensive solutions for you</p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="contact.php" class="btn btn-primary btn-lg">Get Started Today</a>
                    <a href="services.php" class="btn btn-outline-primary btn-lg">View All Services</a>
                    <a href="team.php" class="btn btn-outline-dark btn-lg">Meet Our Team</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>