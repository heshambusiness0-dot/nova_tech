<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'about';
$pageTitle = 'About Us';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header" style="padding-bottom: 4rem;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="mb-3">About <span class="text-gradient">NovaTech</span></h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.9; max-width: 550px;">
                    We're a team of tech enthusiasts passionate about bringing the latest innovations 
                    to your doorstep. Founded in 2020, NovaTech has grown into a trusted online destination
                    for premium electronics and gadgets.
                </p>
            </div>
        </div>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 fade-in-up">
                <div class="glass-card p-4" style="aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center;">
                    <img src="<?= baseUrl('assets/images/about-mission.svg') ?>" alt="Our Mission" 
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-md);">
                </div>
            </div>
            <div class="col-lg-6 fade-in-up">
                <span class="product-category-badge" style="display: inline-block; margin-bottom: 1rem;">Our Mission</span>
                <h2 class="mb-3">Making Premium Tech <span class="text-gradient">Accessible</span></h2>
                <p style="color: var(--text-secondary); line-height: 1.9; margin-bottom: 1.5rem;">
                    At NovaTech, we believe everyone deserves access to the best technology. 
                    We carefully curate products that deliver exceptional quality and value, 
                    ensuring that innovation is never out of reach.
                </p>
                <p style="color: var(--text-secondary); line-height: 1.9;">
                    Every product in our catalog goes through a rigorous vetting process. 
                    We test, evaluate, and only offer items that meet our high standards for 
                    performance, durability, and design.
                </p>
                <div class="row g-4 mt-3">
                    <div class="col-6">
                        <h3 class="text-gradient" style="font-size: 2rem; font-weight: 800;">5+</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">Years of Experience</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-gradient" style="font-size: 2rem; font-weight: 800;">50K+</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">Orders Delivered</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--bg-surface);">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Our Core Values</h2>
            <p>The principles that drive everything we do</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-gem"></i>
                    </div>
                    <h5>Quality First</h5>
                    <p>We never compromise on quality. Every product is tested to ensure it meets the highest standards.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Customer Focus</h5>
                    <p>Our customers are at the heart of every decision. We listen, adapt, and deliver what matters most.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h5>Innovation</h5>
                    <p>We stay ahead of the curve, constantly seeking new technologies and trends to offer our community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Meet Our Team</h2>
            <p>The passionate people behind NovaTech</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5>Alex Rivera</h5>
                    <p class="role">Founder & CEO</p>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">
                        Visionary leader with 10+ years in tech industry.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5>Sarah Chen</h5>
                    <p class="role">Head of Product</p>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">
                        Expert in product curation and quality assurance.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5>Marcus Kim</h5>
                    <p class="role">Lead Developer</p>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">
                        Full-stack engineer building seamless experiences.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5>Emma Walsh</h5>
                    <p class="role">Customer Success</p>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">
                        Ensuring every customer has an amazing experience.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
