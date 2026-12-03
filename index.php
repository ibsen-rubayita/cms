<?php
require "includes/init.php";

$loggedIn = isset($_SESSION["user_id"]);
if ($loggedIn && $_SESSION["role"] == "admin") {
    $homeLink = BASE_URL . "/admin/dashboard.php";
} else {
    $homeLink = BASE_URL . "/user/dashboard.php";
}

$latestNews = [];
$newsError = false;
try {
    $stmt = $pdo->prepare("SELECT title, tag, body, created_at
                           FROM announcements
                           WHERE is_published = :published
                           ORDER BY created_at DESC, id DESC
                           LIMIT :limit");
    $stmt->bindValue(":published", 1, PDO::PARAM_INT);
    $stmt->bindValue(":limit", 3, PDO::PARAM_INT);
    $stmt->execute();
    $latestNews = $stmt->fetchAll();
} catch (PDOException $e) {
    $newsError = true;
}

$showSampleNews = count($latestNews) == 0;
if ($showSampleNews) {
    $latestNews = sampleAnnouncements();
}

$pageTitle = "Home";
include "includes/header.php";
?>

<section class="hero">
    <div class="container hero-inner">
        <div>
            <?php if (ORG_NAME != "") { ?><p class="eyebrow"><?php echo e(ORG_NAME); ?></p><?php } ?>
            <h1>A better way to be heard.</h1>
            <p>Share a complaint or concern, follow its progress, and get updates in one secure place.</p>
            <div class="btn-row">
                <a class="btn btn-dark" href="<?php echo $loggedIn ? e($homeLink) : BASE_URL . "/auth/register.php"; ?>">Get started</a>
                <a class="btn btn-outline" href="#how">How it works</a>
            </div>
        </div>
        <div class="hero-visual" aria-label="Complaint tracking overview">
            <div class="hero-feature-card"><span class="feature-icon"><?php echo iconSvg("inbox"); ?></span><strong>Your concern, clearly tracked</strong><p>See updates and replies as your complaint moves forward.</p></div>
        </div>
    </div>
</section>

<section class="section section-white" id="how">
    <div class="container">
        <p class="eyebrow">A straightforward process</p>
        <h2 class="section-title">From report to resolution.</h2>
        <p class="section-intro">A clear place for people and the teams supporting them to work through concerns.</p>
        <div class="grid-3">
            <article class="card"><span class="step-number">1</span><h3>Submit a complaint</h3><p>Describe what happened and choose whether to share your name.</p></article>
            <article class="card"><span class="step-number">2</span><h3>Follow progress</h3><p>Check the status and read updates from the team handling your report.</p></article>
            <article class="card"><span class="step-number">3</span><h3>Close the loop</h3><p>Review the response and share feedback when your complaint is resolved.</p></article>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container about-grid">
        <div><span class="feature-icon"><?php echo iconSvg("message"); ?></span></div>
        <div class="about-copy"><p class="eyebrow">Built for your organization</p><h2 class="section-title">A respectful process for every concern.</h2><p>CMS helps schools, companies and offices receive reports, assign follow-up and keep communication organized.</p><p>People can submit privately and return to their account to see what happens next.</p></div>
    </div>
</section>

<section class="section section-white" id="news">
    <div class="container">
        <div class="section-heading-row"><div><p class="eyebrow">Updates</p><h2 class="section-title">Announcements</h2><p class="section-intro">News and notices from your organization.</p></div><a class="text-link" href="<?php echo BASE_URL; ?>/news.php">All announcements <span aria-hidden="true">&rarr;</span></a></div>
        <?php if ($showSampleNews) { ?><p class="sample-note"><?php echo $newsError ? "Sample notices are shown while live announcements are unavailable." : "Sample notices are shown until your organization publishes announcements."; ?></p><?php } ?>
        <div class="news-grid news-preview">
            <?php foreach ($latestNews as $story) { ?>
                <article class="card news-card"><div class="news-meta"><span class="badge"><?php echo e($story["tag"] != "" ? $story["tag"] : "Notice"); ?></span><time datetime="<?php echo e(date("Y-m-d", strtotime($story["created_at"]))); ?>"><?php echo e(date("d M Y", strtotime($story["created_at"]))); ?></time></div><h3><?php echo e($story["title"]); ?></h3><p><?php echo e($story["body"]); ?></p></article>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section section-light" id="faq">
    <div class="container faq-layout">
        <div><p class="eyebrow">Need help?</p><h2 class="section-title">Common questions.</h2><p class="section-intro">Find out how complaints are submitted and followed up.</p></div>
        <div class="faq-list">
            <details><summary>Who can submit a complaint?</summary><p>Anyone with an account can submit a complaint to the organization using this system.</p></details>
            <details><summary>Can I submit a complaint privately?</summary><p>Yes. Choose the anonymous option on the submission form if you do not want your name shared with the team handling your complaint.</p></details>
            <details><summary>How do I check for updates?</summary><p>Log in and open your complaints list to see the current status, replies and next steps.</p></details>
            <details><summary>What happens after I submit?</summary><p>An administrator reviews your report, assigns it for follow-up and records updates in your complaint thread.</p></details>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
