<?php
/**
 * Template for CV PDF
 * Variables available: $data (array)
 */
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>CV - <?php echo esc_html($data['full_name']); ?></title>
    <style>
        <?php include WP_CV_GENERATOR_PATH . 'assets/css/style.css'; ?>
    </style>
</head>

<body>
    <div class="cv-template">
        <div class="cv-header">
            <h1><?php echo esc_html($data['full_name']); ?></h1>
            <p><?php echo esc_html($data['email']); ?> | <?php echo esc_html($data['phone']); ?></p>
            <p><?php echo nl2br(esc_html($data['address'])); ?></p>
        </div>

        <?php if (!empty($data['summary'])): ?>
            <div class="cv-section">
                <h3>Professional Summary</h3>
                <p><?php echo nl2br(esc_html($data['summary'])); ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($data['experience'])): ?>
            <div class="cv-section">
                <h3>Experience</h3>
                <?php foreach ($data['experience'] as $exp): ?>
                    <div class="cv-item">
                        <div class="cv-item-title">
                            <?php echo esc_html($exp['title']); ?> at <?php echo esc_html($exp['company']); ?>
                        </div>
                        <div class="cv-item-subtitle">
                            <?php echo esc_html($exp['date']); ?>
                        </div>
                        <p><?php echo nl2br(esc_html($exp['description'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($data['education'])): ?>
            <div class="cv-section">
                <h3>Education</h3>
                <?php foreach ($data['education'] as $edu): ?>
                    <div class="cv-item">
                        <div class="cv-item-title">
                            <?php echo esc_html($edu['degree']); ?>
                        </div>
                        <div class="cv-item-subtitle">
                            <?php echo esc_html($edu['school']); ?>, <?php echo esc_html($edu['year']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>