<?php
$pageTitle = "Our Team";
$pageDescription = "Meet the talented youth-driven team behind PrimeTech Solutions - experienced IT professionals dedicated to delivering exceptional results.";
include 'includes/header.php';

// Get team members from database
require_once 'database/connection.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM team_members ORDER BY id";
$stmt = $db->prepare($query);
$stmt->execute();
$teamMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Page Header -->
<section class="page-header bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Meet Our Team</h1>
                <p class="lead mb-4">The Youth-Driven Professionals Behind PrimeTech Solutions</p>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <p class="mb-0">We're a diverse group of young IT professionals combining technical expertise with innovative thinking to deliver comprehensive technology solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Team Members Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Meet Our Team Members</h2>
                <p class="lead">Get to know the talented individuals driving our success</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <?php foreach ($teamMembers as $member): ?>
            <div class="col-xl-6 col-lg-8 col-md-10 mb-5 fade-in">
                <div class="team-card card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="row align-items-center h-100">
                            <!-- Profile Picture Column -->
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <div class="position-relative d-inline-block">
                                    <?php if (!empty($member['photo'])): ?>
                                        <img src="./assets/images/team/<?php echo htmlspecialchars($member['photo']); ?>" 
                                             alt="<?php echo htmlspecialchars($member['name']); ?>" 
                                             class="team-profile-img rounded-circle shadow">
                                    <?php else: ?>
                                        <div class="team-profile-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow">
                                            <i class="fas fa-user fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="status-indicator bg-success rounded-circle"></div>
                                </div>
                                <div class="mt-3">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($member['name']); ?></h5>
                                    <p class="team-role text-primary fw-bold mb-0"><?php echo htmlspecialchars($member['role']); ?></p>
                                </div>
                            </div>
                            
                            <!-- Bio and Skills Column -->
                            <div class="col-md-8">
                                <div class="team-bio">
                                    <p class="card-text mb-4"><?php echo htmlspecialchars($member['bio']); ?></p>
                                    
                                    <?php if (!empty($member['skills'])): ?>
                                    <div class="skills-section">
                                        <h6 class="mb-3 text-dark">Skills & Expertise</h6>
                                        <div class="skill-tags">
                                            <?php
                                            $skills = explode(',', $member['skills']);
                                            foreach ($skills as $skill):
                                                $trimmedSkill = trim($skill);
                                                if (!empty($trimmedSkill)):
                                            ?>
                                            <span class="skill-badge"><?php echo $trimmedSkill; ?></span>
                                            <?php
                                                endif;
                                            endforeach; 
                                            ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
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

<!-- Team Structure Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Team Structure</h2>
                <p class="lead">Organized for efficiency and collaboration across all service domains</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="team-structure-icon mx-auto mb-4">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4 class="mb-3">Development Team</h4>
                    <p class="mb-3">Specializing in web development, mobile applications, and custom software solutions using modern technologies.</p>
                    <div class="structure-skills">
                        <span class="badge bg-primary me-1 mb-1">Web Development</span>
                        <span class="badge bg-primary me-1 mb-1">Mobile Apps</span>
                        <span class="badge bg-primary me-1 mb-1">UI/UX Design</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="team-structure-icon mx-auto mb-4">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4 class="mb-3">IT Support Team</h4>
                    <p class="mb-3">Providing comprehensive technical support, hardware repair, networking solutions, and system maintenance services.</p>
                    <div class="structure-skills">
                        <span class="badge bg-primary me-1 mb-1">Hardware Repair</span>
                        <span class="badge bg-primary me-1 mb-1">Networking</span>
                        <span class="badge bg-primary me-1 mb-1">IT Support</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="team-structure-icon mx-auto mb-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4 class="mb-3">Business Team</h4>
                    <p class="mb-3">Managing client relations, project coordination, digital marketing, and business strategy development.</p>
                    <div class="structure-skills">
                        <span class="badge bg-primary me-1 mb-1">Project Management</span>
                        <span class="badge bg-primary me-1 mb-1">Digital Marketing</span>
                        <span class="badge bg-primary me-1 mb-1">Client Relations</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Expertise Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Comprehensive Skills</h2>
                <p class="lead">Expertise across all technology domains to serve your complete IT needs</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 fade-in">
                <div class="skill-category">
                    <h4 class="text-primary mb-3"><i class="fas fa-laptop-code me-2"></i>Digital Development</h4>
                    <div class="skill-tags">
                        <span class="badge bg-primary me-1 mb-1">Web Development</span>
                        <span class="badge bg-primary me-1 mb-1">PHP</span>
                        <span class="badge bg-primary me-1 mb-1">JavaScript</span>
                        <span class="badge bg-primary me-1 mb-1">HTML/CSS</span>
                        <span class="badge bg-primary me-1 mb-1">MySQL</span>
                        <span class="badge bg-primary me-1 mb-1">Bootstrap</span>
                        <span class="badge bg-primary me-1 mb-1">Mobile App Development</span>
                        <span class="badge bg-primary me-1 mb-1">React Native</span>
                        <span class="badge bg-primary me-1 mb-1">Flutter</span>
                        <span class="badge bg-primary me-1 mb-1">UI/UX Design</span>
                        <span class="badge bg-primary me-1 mb-1">Figma</span>
                        <span class="badge bg-primary me-1 mb-1">Adobe Creative Suite</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in">
                <div class="skill-category">
                    <h4 class="text-primary mb-3"><i class="fas fa-tools me-2"></i>IT Support & Services</h4>
                    <div class="skill-tags">
                        <span class="badge bg-primary me-1 mb-1">Computer Hardware Repair</span>
                        <span class="badge bg-primary me-1 mb-1">Software Installation</span>
                        <span class="badge bg-primary me-1 mb-1">Networking</span>
                        <span class="badge bg-primary me-1 mb-1">System Configuration</span>
                        <span class="badge bg-primary me-1 mb-1">IT Consulting</span>
                        <span class="badge bg-primary me-1 mb-1">School IT Support</span>
                        <span class="badge bg-primary me-1 mb-1">Application Packages</span>
                        <span class="badge bg-primary me-1 mb-1">Technical Support</span>
                        <span class="badge bg-primary me-1 mb-1">Troubleshooting</span>
                        <span class="badge bg-primary me-1 mb-1">System Maintenance</span>
                        <span class="badge bg-primary me-1 mb-1">Hardware Diagnostics</span>
                        <span class="badge bg-primary me-1 mb-1">Virus Removal</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Values Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Why Our Team Stands Out</h2>
                <p class="lead">The unique qualities that make our youth-driven team exceptional</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="values-icon mx-auto mb-4">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4 class="mb-3">Continuous Learning</h4>
                    <p class="mb-0">Our team regularly updates skills and stays current with the latest technologies and industry trends across web development, mobile apps, and IT support.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="values-icon mx-auto mb-4">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-3">Collaborative Approach</h4>
                    <p class="mb-0">We work together seamlessly, combining diverse expertise in development, design, and technical support to deliver comprehensive solutions.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 fade-in">
                <div class="text-center p-4 h-100">
                    <div class="values-icon mx-auto mb-4">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4 class="mb-3">Innovation Focus</h4>
                    <p class="mb-0">Young minds bring fresh perspectives and innovative approaches to every project, from web development to computer repair services.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Join Team CTA -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0 fade-in">
                <h3 class="mb-3">Want to Join Our Growing Team?</h3>
                <p class="mb-0 lead">We're always looking for talented young professionals who are passionate about technology and innovation. Bring your skills in development, design, IT support, or business and grow with us in a collaborative, dynamic environment.</p>
            </div>
            <div class="col-lg-4 text-lg-end fade-in">
                <a href="contact.php" class="btn btn-light btn-lg px-4">
                    <i class="fas fa-paper-plane me-2"></i>Get in Touch
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>