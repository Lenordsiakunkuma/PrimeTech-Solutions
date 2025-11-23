<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "About Us";
$pageDescription = "Learn about our youth-driven IT team providing web development, mobile apps, computer services, school support, and business solutions.";
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4">About PrimeTech Solutions</h1>
                <p class="lead">Youth-Driven Innovation in IT Solutions</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 fade-in">
                <h2 class="section-title">Our Story</h2>
                <p class="mb-4">PrimeTech Solutions was founded by a group of young IT professionals who saw the need for comprehensive technology solutions that combine modern digital services with essential IT support.</p>
                <p class="mb-4">We started with a vision to bridge the gap between cutting-edge web development and practical, everyday IT support services. What began as a small team has grown into a full-service IT agency offering everything from web applications to computer repairs.</p>
                <p>Our youth-driven approach gives us a unique advantage - we understand both the latest digital technologies and the fundamental IT needs of businesses, schools, and individuals.</p>
            </div>
            <div class="col-lg-6 fade-in">
                <div class="about-story-placeholder">
                    <i class="fas fa-laptop-code fa-4x mb-3"></i>
                    <h4>Comprehensive IT Solutions</h4>
                    <p>From web development to hardware repair</p>
                    <div class="mt-4">
                        <div class="d-flex justify-content-around text-center">
                            <div>
                                <h5 class="text-primary">Digital</h5>
                                <small>Web & Apps</small>
                            </div>
                            <div>
                                <h5 class="text-primary">Support</h5>
                                <small>IT Services</small>
                            </div>
                            <div>
                                <h5 class="text-primary">Growth</h5>
                                <small>Team Development</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To deliver innovative, high-quality IT solutions including web development, mobile applications, computer services, and educational support while fostering a new generation of tech talent and leadership.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become the leading youth-driven IT solutions provider, recognized for our comprehensive services spanning digital innovation, technical support, and community-focused technology solutions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why We Created This Group Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Group Mission</h2>
                <p class="lead">Why we formed this comprehensive IT team</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="mission-objectives">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-laptop-code text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Digital Innovation Services</h5>
                            <p class="mb-0">Offer professional web development, mobile applications, UI/UX design, and digital marketing solutions</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-laptop-medical text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Professional Computer Services</h5>
                            <p class="mb-0">Provide hardware repair, software installation, networking, and application packages to the community</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-chalkboard-teacher text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>School IT Support</h5>
                            <p class="mb-0">Offer technology assistance to educational institutions including maintenance, setups, and teaching support</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-briefcase text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Business Solutions</h5>
                            <p class="mb-0">Deliver reliable tech solutions to companies while building our reputation as a dependable IT team</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-rocket text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5>Team Growth & Collaboration</h5>
                            <p class="mb-0">Work together, share ideas, and grow both in technical skills and business expertise across all service areas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comprehensive Services Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Comprehensive Service Areas</h2>
                <p class="lead">Complete IT solutions for all your technology needs</p>
            </div>
        </div>
        
        <!-- Digital Services -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h3 class="text-primary">Digital Solutions & Development</h3>
                <p class="lead">Modern web and mobile technology services</p>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4>Web Development</h4>
                    <p>We create responsive, modern websites using the latest technologies like HTML5, CSS3, JavaScript, and PHP. Our websites are optimized for performance and SEO.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check text-primary me-2"></i>Responsive Design</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Modern Technologies</li>
                        <li><i class="fas fa-check text-primary me-2"></i>SEO Optimization</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mobile App Development</h4>
                    <p>Native and cross-platform mobile applications for iOS and Android. We use React Native and Flutter for efficient development and optimal performance.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check text-primary me-2"></i>iOS & Android</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Cross-Platform</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Modern Frameworks</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- IT Support Services -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h3 class="text-primary">IT Support & Technical Services</h3>
                <p class="lead">Practical computer and networking solutions</p>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4>Hardware & Repair</h4>
                    <p>Computer diagnostics, hardware repair, peripheral maintenance, and system upgrades for individuals and businesses.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check text-primary me-2"></i>Computer Diagnostics</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Hardware Repair</li>
                        <li><i class="fas fa-check text-primary me-2"></i>System Upgrades</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <h4>Educational Support</h4>
                    <p>School computer lab setup, educational software installation, teacher training, and ongoing IT support for learning institutions.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check text-primary me-2"></i>Lab Setup</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Teaching Support</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Software Configuration</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h4>Business Solutions</h4>
                    <p>Company networking, system configuration, IT consulting, and reliable tech support for business operations and growth.</p>
                    <ul class="list-unstyled mt-3">
                        <li><i class="fas fa-check text-primary me-2"></i>Business Networking</li>
                        <li><i class="fas fa-check text-primary me-2"></i>System Configuration</li>
                        <li><i class="fas fa-check text-primary me-2"></i>IT Consulting</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Values</h2>
                <p class="lead">The principles that guide everything we do</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>We constantly explore new technologies and approaches to deliver cutting-edge solutions that give our clients a competitive advantage across all service areas.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Collaboration</h4>
                    <p>We work closely with our clients as partners and within our team, ensuring visions are realized and objectives are met through our comprehensive solutions.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="about-feature h-100">
                    <div class="about-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Continuous Learning</h4>
                    <p>As a youth-driven team, we're committed to staying at the forefront of technology through continuous learning and skill development in all IT domains.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Approach Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Collaborative Approach</h2>
                <p class="lead">How we work together to deliver exceptional service across all domains</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h4>Cross-Functional Teams</h4>
                    <p>Our team members collaborate across web development, IT support, and technical services to provide comprehensive solutions.</p>
                    <div class="mt-3">
                        <span class="badge bg-primary me-1">Web Developers</span>
                        <span class="badge bg-primary me-1">IT Technicians</span>
                        <span class="badge bg-primary">Support Specialists</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <i class="fas fa-project-diagram fa-3x text-primary mb-3"></i>
                    <h4>Integrated Projects</h4>
                    <p>We execute projects that combine digital solutions with practical IT support, creating comprehensive technology ecosystems for our clients.</p>
                    <div class="mt-3">
                        <span class="badge bg-primary me-1">Digital Solutions</span>
                        <span class="badge bg-primary me-1">IT Infrastructure</span>
                        <span class="badge bg-primary">Ongoing Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Youth-Driven Section -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title text-white">Why Our Youth-Driven Approach Matters</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-sync-alt fa-3x mb-3"></i>
                    <h4>Adaptability</h4>
                    <p>Our young team quickly adapts to new technologies and market changes, ensuring your solutions are always current and effective across web development and IT support.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-lightbulb fa-3x mb-3"></i>
                    <h4>Fresh Perspectives</h4>
                    <p>We bring innovative ideas and creative approaches that challenge conventional thinking and deliver exceptional results in both digital and practical IT solutions.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-bolt fa-3x mb-3"></i>
                    <h4>Energy & Commitment</h4>
                    <p>We bring energy, enthusiasm, and strong commitment to every project, whether it's developing a web application or repairing computer hardware.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="text-center p-4">
                    <i class="fas fa-heart fa-3x mb-3"></i>
                    <h4>Community Focus</h4>
                    <p>We're passionate about serving our community - from building websites for local businesses to supporting schools and individuals with their IT needs.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Join Mission Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 fade-in">
                <h3 class="mb-3">Ready to Work With Our Comprehensive IT Team?</h3>
                <p class="mb-0">Whether you need a new website, mobile app, computer repair, school IT support, or business technology solutions, we have the expertise to help you succeed.</p>
            </div>
            <div class="col-md-4 text-md-end fade-in">
                <a href="contact.php" class="btn btn-primary btn-lg">Get Started Today</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>