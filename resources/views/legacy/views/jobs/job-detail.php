<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/x-icon" href="/images/logo.ico">
    <title>PHP Backend Developer - ArchHire</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <!-- ================= HEADER ================= -->
    <header class="header">
        <div class="container header-container">
            <a href="../../index.php" class="brand" aria-label="ArchHire IT - Trang chủ"><span class="brand-mark" style="overflow:hidden;padding:0"><img src="/images/logo.ico" alt="ArchHire" style="width:100%;height:100%;object-fit:contain"></span><span>ArchHire <span class="brand-accent">IT</span></span></a>

            <nav class="navbar">
                <a href="../../index.php">Trang chủ</a>
                <a href="jobs.php" class="active">Việc làm</a>
                <a href="../companies/companies.php">Công ty</a>
                <a href="creater-cv.php">Tạo CV</a>
            </nav>

            <div class="header-actions">
                <a href="../auth/login.php" class="login-link">Đăng nhập</a>
                <a href="../auth/register.php" class="btn btn-primary">Đăng ký</a>
            </div>

            <button class="menu-toggle" aria-label="Toggle menu">☰</button>
        </div>
    </header>

    <!-- ================= MAIN ================= -->
    <main class="job-detail-page">

        <!-- ================= JOB HEADER ================= -->
        <section class="job-detail-header">
            <div class="container">
                <div class="breadcrumb">
                    <a href="../../index.php">Trang chủ</a>
                    <span>/</span>
                    <a href="jobs.php">Việc làm</a>
                    <span>/</span>
                    <strong>Chi tiết</strong>
                </div>

                <div class="job-detail-heading">
                    <div class="company-logo-large">T</div>

                    <div class="job-title-area">
                        <div class="job-title-row">
                            <h1>PHP Backend Developer</h1>
                            <button type="button" class="detail-save-job" title="Lưu việc làm">♡</button>
                        </div>

                        <a href="#" class="company-name">TechViet Solutions</a>

                        <div class="detail-meta">
                            <span>📍 Hà Nội</span>
                            <span>💼 Full-time</span>
                            <span>💰 15 - 25 triệu</span>
                            <span>🕒 Đăng 2 ngày trước</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= CONTENT ================= -->
        <section class="job-detail-content">
            <div class="container">
                <div class="detail-layout">

                    <!-- ================= LEFT: MAIN CONTENT ================= -->
                    <div class="detail-main">

                        <!-- MÔ TẢ CÔNG VIỆC -->
                        <section class="detail-section">
                            <h2>Mô tả công việc</h2>
                            <p>TechViet Solutions đang tìm kiếm PHP Backend Developer tham gia phát triển các sản phẩm web của công ty.</p>
                            <p>Bạn sẽ làm việc cùng đội ngũ Developer, Designer và Product để xây dựng những sản phẩm có khả năng phục vụ hàng nghìn người dùng.</p>

                            <h3>Trách nhiệm</h3>
                            <ul>
                                <li>Phát triển và bảo trì hệ thống backend bằng PHP.</li>
                                <li>Thiết kế và xây dựng REST API.</li>
                                <li>Làm việc với MySQL và tối ưu truy vấn cơ sở dữ liệu.</li>
                                <li>Phối hợp với Frontend Developer để tích hợp API.</li>
                                <li>Tham gia review code và cải thiện chất lượng hệ thống.</li>
                            </ul>
                        </section>

                        <!-- YÊU CẦU ƯNG VIÊN -->
                        <section class="detail-section">
                            <h2>Yêu cầu ứng viên</h2>
                            <ul>
                                <li>Có kiến thức về PHP và lập trình hướng đối tượng.</li>
                                <li>Có kinh nghiệm với MySQL.</li>
                                <li>Hiểu HTML, CSS và JavaScript.</li>
                                <li>Biết sử dụng Git.</li>
                                <li>Có tư duy giải quyết vấn đề tốt.</li>
                            </ul>
                        </section>

                        <!-- QUYỀN LỢI -->
                        <section class="detail-section">
                            <h2>Quyền lợi</h2>
                            <ul>
                                <li>Mức lương cạnh tranh từ 15 - 25 triệu.</li>
                                <li>Thưởng theo hiệu quả công việc.</li>
                                <li>Được đào tạo và nâng cao chuyên môn.</li>
                                <li>Môi trường làm việc trẻ, chuyên nghiệp.</li>
                                <li>Có cơ hội thăng tiến.</li>
                            </ul>
                        </section>

                        <!-- KỸ NĂNG -->
                        <section class="detail-section">
                            <h2>Kỹ năng</h2>
                            <div class="detail-skills">
                                <span>PHP</span>
                                <span>MySQL</span>
                                <span>Laravel</span>
                                <span>REST API</span>
                                <span>Git</span>
                            </div>
                        </section>

                        <!-- CÔNG TY -->
                        <section class="detail-section company-detail">
                            <h2>Về TechViet Solutions</h2>
                            <p>TechViet Solutions là công ty công nghệ tập trung phát triển các sản phẩm phần mềm phục vụ doanh nghiệp.</p>
                            <a href="#">Xem trang công ty →</a>
                        </section>

                    </div>

                    <!-- ================= RIGHT: SIDEBAR ================= -->
                    <aside class="detail-sidebar">

                        <!-- APPLY CARD -->
                        <div class="apply-card">
                            <div class="apply-price">
                                <span>Mức lương</span>
                                <strong>15 - 25 triệu</strong>
                            </div>

                            <div class="apply-info">
                                <div>
                                    <span>📍</span>
                                    <div>
                                        <small>Địa điểm</small>
                                        <strong>Hà Nội</strong>
                                    </div>
                                </div>
                                <div>
                                    <span>💼</span>
                                    <div>
                                        <small>Loại công việc</small>
                                        <strong>Full-time</strong>
                                    </div>
                                </div>
                                <div>
                                    <span>🎓</span>
                                    <div>
                                        <small>Kinh nghiệm</small>
                                        <strong>1 - 2 năm</strong>
                                    </div>
                                </div>
                            </div>

                            <a href="../candidate/apply.php"><button type="button" class="apply-button">Ứng tuyển ngay</button></a>
                            <button type="button" class="save-button">♡ &nbsp; Lưu việc làm</button>
                            <p class="apply-note">Tin tuyển dụng được đăng 2 ngày trước.</p>
                        </div>

                        <!-- COMPANY CARD -->
                        <div class="company-card">
                            <span class="company-card-label">NHÀ TUYỂN DỤNG</span>

                            <div class="company-card-heading">
                                <div class="company-logo-small">T</div>
                                <div>
                                    <h3>TechViet Solutions</h3>
                                    <span>Công nghệ thông tin</span>
                                </div>
                            </div>

                            <div class="company-stats">
                                <div>
                                    <strong>50-100</strong>
                                    <span>Nhân viên</span>
                                </div>
                                <div>
                                    <strong>2018</strong>
                                    <span>Thành lập</span>
                                </div>
                            </div>

                            <a href="#" class="company-link">Xem thông tin công ty →</a>
                        </div>

                    </aside>

                </div>
            </div>
        </section>

    </main>

    <script src="/js/main.js"></script>
</body>
</html>