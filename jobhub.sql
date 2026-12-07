-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 12:04 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jobhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `cv_id` bigint(20) UNSIGNED NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `status` enum('pending','reviewing','interview','accepted','rejected','withdrawn') NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `applicant_name` varchar(255) DEFAULT NULL,
  `applicant_email` varchar(255) DEFAULT NULL,
  `applicant_phone` varchar(30) DEFAULT NULL,
  `applicant_address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `candidate_id`, `cv_id`, `cover_letter`, `status`, `applied_at`, `updated_at`, `applicant_name`, `applicant_email`, `applicant_phone`, `applicant_address`) VALUES
(1, 1, 1, 1, 'Em mong muốn được tham gia vị trí PHP Backend Developer và phát triển kỹ năng backend.', 'reviewing', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(2, 2, 1, 1, 'Em có nền tảng PHP và MySQL, đồng thời đang phát triển kỹ năng Laravel.', 'pending', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(3, 3, 2, 2, 'Em có kinh nghiệm phát triển giao diện web responsive và JavaScript.', 'interview', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(4, 5, 3, 3, 'Em có hơn 3 năm kinh nghiệm phát triển backend bằng PHP và Laravel.', 'accepted', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(5, 7, 4, 4, 'Em có kinh nghiệm thiết kế UI/UX và sử dụng Figma.', 'reviewing', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(6, 4, 5, 5, 'Em có kinh nghiệm phát triển cả frontend và backend.', 'interview', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(7, 9, 5, 5, 'Em mong muốn được tham gia phát triển nền tảng EduTech.', 'pending', '2026-08-29 11:15:50', '2026-08-29 11:15:50', NULL, NULL, NULL, NULL),
(8, 2, 6, 6, NULL, 'pending', '2026-10-31 21:11:55', '2026-10-31 21:11:55', 'Huyền Đỗ', 'dohuyen09112005@gmail.com', '0962131681', NULL),
(9, 12, 6, 7, 'Tôi giỏi lắm hãy tuyển tôi đi', 'interview', '2026-11-28 04:47:30', '2026-11-28 04:48:32', 'Huyền Đỗ', 'dohuyen09112005@gmail.com', '0962131681', 'Thiên Lộc, Hà Nội'),
(10, 13, 6, 9, 'Hãy lựa chọn tôi đi', 'accepted', '2026-11-29 02:57:02', '2026-11-29 03:03:36', 'Huyền Đỗ', 'dohuyen09112005@gmail.com', '0962131681', 'Thiên Lộc, Hà Nội'),
(11, 14, 9, 10, 'Tôi có 4 năm kinh nghiệm khám nội khoa và mong muốn gắn bó cùng Bệnh viện Thu Cúc.', 'interview', '2026-11-14 08:00:00', '2026-11-15 09:00:00', 'Nguyễn Tuấn Minh', 'bs.nguyentuanminh@gmail.com', '0951112221', 'Tây Hồ, Hà Nội'),
(12, 23, 10, 11, 'Em thành thạo phần mềm MISA và có kinh nghiệm quyết toán thuế doanh nghiệp.', 'accepted', '2026-11-14 08:15:00', '2026-11-16 10:00:00', 'Đặng Thu Lan', 'kt.dangthulan@gmail.com', '0951112222', 'Cầu Giấy, Hà Nội'),
(13, 26, 11, 12, 'Tôi có 5 năm kinh nghiệm giám sát thi công công trình cao tầng và quản lý tiến độ.', 'interview', '2026-11-14 08:30:00', '2026-11-15 11:00:00', 'Bùi Hoàng Nam', 'xd.buihoangnam@gmail.com', '0951112223', 'Quận 7, TP. Hồ Chí Minh'),
(14, 25, 12, 13, 'Em có kinh nghiệm soạn thảo và rà soát hợp đồng thương mại trong nước và quốc tế.', 'interview', '2026-11-14 08:45:00', '2026-11-15 14:00:00', 'Ngô Thị Mai', 'luat.ngothimai@gmail.com', '0951112224', 'Hoàn Kiếm, Hà Nội'),
(15, 17, 13, 14, 'Tôi đạt chứng chỉ IELTS 8.0 và có 4 năm kinh nghiệm giảng dạy luyện thi.', 'accepted', '2026-11-14 09:00:00', '2026-11-16 09:30:00', 'Dương Quốc Anh', 'gv.duongquocanh@gmail.com', '0951112225', 'Hải Châu, Đà Nẵng'),
(16, 38, 14, 15, 'Em có kinh nghiệm tối ưu quảng cáo đa kênh Google Ads và Meta Ads với ngân sách lớn.', 'interview', '2026-11-14 09:15:00', '2026-11-15 15:00:00', 'Lý Thanh Hà', 'mkt.lythanhha@gmail.com', '0951112226', 'Bình Thạnh, TP. Hồ Chí Minh'),
(17, 29, 15, 16, 'Tôi thành thạo SolidWorks, AutoCAD và có kinh nghiệm thiết kế khuôn mẫu cơ khí.', 'reviewing', '2026-11-14 09:30:00', '2026-11-14 09:30:00', 'Trương Văn Hùng', 'ck.truongvanhung@gmail.com', '0951112227', 'Núi Thành, Quảng Nam'),
(18, 40, 16, 17, 'Em gửi kèm portfolio thiết kế nhận diện thương hiệu và ấn phẩm truyền thông.', 'interview', '2026-11-14 09:45:00', '2026-11-15 16:00:00', 'Phan Ngọc Linh', 'ds.phanngoclinh@gmail.com', '0951112228', 'Quận 3, TP. Hồ Chí Minh'),
(19, 19, 17, 18, 'Tôi có 3 năm kinh nghiệm thẩm định tín dụng doanh nghiệp SME tại ngân hàng.', 'accepted', '2026-11-14 10:00:00', '2026-11-16 11:00:00', 'Vũ Đức Thành', 'nh.vuducthanh@gmail.com', '0951112229', 'Hai Bà Trưng, Hà Nội'),
(20, 43, 18, 19, 'Em có kinh nghiệm tuyển dụng nhân sự cấp trung và xây dựng mạng lưới ứng viên.', 'interview', '2026-11-14 10:15:00', '2026-11-15 10:30:00', 'Hoàng Thùy Trang', 'hr.hoangthuytrang@gmail.com', '0951112230', 'Tân Bình, TP. Hồ Chí Minh'),
(21, 33, 19, 20, 'Tôi có 5 năm kinh nghiệm quản lý chuỗi nhà hàng, tối ưu doanh thu và chi phí F&B.', 'interview', '2026-11-14 10:30:00', '2026-11-15 13:30:00', 'Đinh Trung Kiên', 'fb.dinhtrungkien@gmail.com', '0951112231', 'Đống Đa, Hà Nội'),
(22, 31, 20, 21, 'Em có kinh nghiệm giám sát tiền sảnh tại resort 5 sao và giao tiếp tiếng Anh lưu loát.', 'reviewing', '2026-11-14 10:45:00', '2026-11-14 10:45:00', 'Trịnh Minh Châu', 'dl.trinhminhchau@gmail.com', '0951112232', 'Sơn Trà, Đà Nẵng'),
(23, 35, 21, 22, 'Tôi tốt nghiệp chuyên ngành Khoa học cây trồng và am hiểu vùng nguyên liệu ĐBSCL.', 'accepted', '2026-11-14 11:00:00', '2026-11-16 14:00:00', 'Mai Xuân Trường', 'nn.maixuantruong@gmail.com', '0951112233', 'Long Xuyên, An Giang'),
(24, 49, 22, 23, 'Em thành thạo SQL, Python và Power BI để phân tích dữ liệu tài chính doanh nghiệp.', 'interview', '2026-11-14 11:15:00', '2026-11-15 09:30:00', 'Lâm Phương Thảo', 'da.lamphuongthao@gmail.com', '0951112234', 'Quận 1, TP. Hồ Chí Minh'),
(25, 46, 23, 24, 'Tôi có 4 năm kinh nghiệm phát triển hệ thống Java Spring Boot Microservices.', 'interview', '2026-11-14 11:30:00', '2026-11-15 10:00:00', 'Châu Tuấn Anh', 'it.chautuananh@gmail.com', '0951112235', 'Nam Từ Liêm, Hà Nội'),
(26, 21, 24, 25, 'Em có 2 năm kinh nghiệm trợ lý kiểm toán báo cáo tài chính tại Big4.', 'accepted', '2026-11-14 11:45:00', '2026-11-16 15:00:00', 'Tôn Nữ Quỳnh Như', 'kiemtoan.quynhnhu@gmail.com', '0951112236', 'Quận 1, TP. Hồ Chí Minh'),
(27, 27, 25, 26, 'Tôi có 5 năm kinh nghiệm chủ trì thiết kế kiến trúc khách sạn và công trình cao tầng.', 'interview', '2026-11-14 13:00:00', '2026-11-15 14:30:00', 'Hồ Mạnh Cường', 'kts.homanhcuong@gmail.com', '0951112237', 'Ba Đình, Hà Nội'),
(28, 39, 26, 27, 'Em có kinh nghiệm xây dựng kịch bản và sản xuất video ngắn TikTok đạt triệu lượt xem.', 'interview', '2026-11-14 13:15:00', '2026-11-15 15:30:00', 'Lương Bảo Ngọc', 'media.luongbaongoc@gmail.com', '0951112238', 'Thanh Xuân, Hà Nội'),
(29, 50, 27, 28, 'Tôi thành thạo nghiệp vụ khai báo hải quan điện tử và điều phối chuỗi cung ứng quốc tế.', 'accepted', '2026-11-14 13:30:00', '2026-11-16 16:00:00', 'Tạ Quang Huy', 'hc.taquanghuy@gmail.com', '0951112239', 'Lê Chân, Hải Phòng'),
(30, 16, 28, 29, 'Em tốt nghiệp Đại học Y Dược TP.HCM và có kinh nghiệm tư vấn dược lâm sàng.', 'interview', '2026-11-14 13:45:00', '2026-11-15 16:30:00', 'Cao Thị Yến', 'duoc.caothiyen@gmail.com', '0951112240', 'Quận 10, TP. Hồ Chí Minh'),
(31, 47, 23, 24, 'Ngoài Java, tôi cũng có 3 năm kinh nghiệm phát triển dự án trên nền tảng .NET Core.', 'pending', '2026-11-15 08:00:00', '2026-11-15 08:00:00', 'Châu Tuấn Anh', 'it.chautuananh@gmail.com', '0951112235', 'Nam Từ Liêm, Hà Nội'),
(32, 24, 12, 13, 'Em mong muốn thử sức ở vị trí Luật sư tư vấn đầu tư nước ngoài.', 'pending', '2026-11-15 08:30:00', '2026-11-15 08:30:00', 'Ngô Thị Mai', 'luat.ngothimai@gmail.com', '0951112224', 'Hoàn Kiếm, Hà Nội'),
(33, 41, 26, 27, 'Em có kinh nghiệm quản trị fanpage và xây dựng cộng đồng người dùng trẻ.', 'reviewing', '2026-11-15 09:00:00', '2026-11-15 09:00:00', 'Lương Bảo Ngọc', 'media.luongbaongoc@gmail.com', '0951112238', 'Thanh Xuân, Hà Nội'),
(34, 44, 18, 19, 'Em nắm vững quy trình tính lương, BHXH và chính sách C&B cho doanh nghiệp.', 'pending', '2026-11-15 09:30:00', '2026-11-15 09:30:00', 'Hoàng Thùy Trang', 'hr.hoangthuytrang@gmail.com', '0951112230', 'Tân Bình, TP. Hồ Chí Minh'),
(35, 52, 11, 12, 'Tôi có kinh nghiệm làm việc với các dự án bất động sản dân dụng tại TP.HCM.', 'rejected', '2026-11-15 10:00:00', '2026-11-16 09:00:00', 'Bùi Hoàng Nam', 'xd.buihoangnam@gmail.com', '0951112223', 'Quận 7, TP. Hồ Chí Minh');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(500) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `job_title` varchar(150) DEFAULT NULL,
  `city` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `user_id`, `full_name`, `phone`, `date_of_birth`, `gender`, `address`, `avatar`, `bio`, `created_at`, `updated_at`, `job_title`, `city`) VALUES
(1, 1, 'Nguyễn Văn An', '0901234567', '2002-05-15', 'male', 'Hà Nội', '/uploads/avatars/nguyen-van-an.jpg', 'Sinh viên ngành Kỹ thuật phần mềm, định hướng Backend PHP.', '2026-08-29 11:09:45', '2026-08-29 11:09:45', NULL, NULL),
(2, 2, 'Trần Thị Bình', '0912345678', '2001-08-20', 'female', 'Hà Nội', '/uploads/avatars/tran-thi-binh.jpg', 'Frontend Developer yêu thích xây dựng giao diện web.', '2026-08-29 11:09:45', '2026-08-29 11:09:45', NULL, NULL),
(3, 3, 'Lê Văn Cường', '0923456789', '2000-03-10', 'male', 'Đà Nẵng', '/uploads/avatars/le-van-cuong.jpg', 'Backend Developer có kinh nghiệm PHP và Laravel.', '2026-08-29 11:09:45', '2026-08-29 11:09:45', NULL, NULL),
(4, 4, 'Phạm Thị Dung', '0934567890', '2002-11-25', 'female', 'TP. Hồ Chí Minh', '/uploads/avatars/pham-thi-dung.jpg', 'UI/UX Designer và Frontend Developer.', '2026-08-29 11:09:45', '2026-08-29 11:09:45', NULL, NULL),
(5, 5, 'Hoàng Văn Đức', '0945678901', '2001-01-30', 'male', 'Hà Nội', '/uploads/avatars/hoang-van-duc.jpg', 'Fullstack Developer quan tâm đến hệ thống web và API.', '2026-08-29 11:09:45', '2026-08-29 11:09:45', NULL, NULL),
(6, 12, 'Huyền Đỗ', '0962131681', '2005-11-09', 'female', 'Thiên Lộc, Hà Nội', 'candidate-avatars/12/mEu0Ez1GjUxrMYtVZJsKbI1zffKXUT8eGRqPQY86.jpg', 'Tôi muốn tìm việc PHP', '2026-10-31 20:40:47', '2026-11-28 05:11:28', 'Thực tập sinh', 'hn'),
(7, 14, 'Huyền admin', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 08:19:56', '2026-11-01 08:19:56', NULL, NULL),
(8, 15, 'Trần Hằng', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-22 17:55:43', '2026-11-22 17:55:43', NULL, NULL),
(9, 17, 'Nguyễn Tuấn Minh', '0951112221', '1997-04-12', 'male', 'Tây Hồ, Hà Nội', '/uploads/avatars/nguyen-tuan-minh.jpg', 'Bác sĩ đa khoa có 4 năm kinh nghiệm khám và điều trị nội khoa.', '2026-11-02 08:01:00', '2026-11-02 08:01:00', 'Bác sĩ Đa khoa', 'hn'),
(10, 18, 'Đặng Thu Lan', '0951112222', '2000-07-19', 'female', 'Cầu Giấy, Hà Nội', '/uploads/avatars/dang-thu-lan.jpg', 'Kế toán tổng hợp nắm vững nghiệp vụ thuế và báo cáo tài chính.', '2026-11-02 08:06:00', '2026-11-02 08:06:00', 'Kế toán Tổng hợp', 'hn'),
(11, 19, 'Bùi Hoàng Nam', '0951112223', '1998-12-05', 'male', 'Quận 7, TP. Hồ Chí Minh', '/uploads/avatars/bui-hoang-nam.jpg', 'Kỹ sư xây dựng dân dụng và công nghiệp với 5 năm giám sát công trình.', '2026-11-02 08:11:00', '2026-11-02 08:11:00', 'Kỹ sư Xây dựng', 'hcm'),
(12, 20, 'Ngô Thị Mai', '0951112224', '1999-02-28', 'female', 'Hoàn Kiếm, Hà Nội', '/uploads/avatars/ngo-thi-mai.jpg', 'Chuyên viên pháp chế doanh nghiệp và tư vấn hợp đồng thương mại.', '2026-11-02 08:16:00', '2026-11-02 08:16:00', 'Chuyên viên Pháp chế', 'hn'),
(13, 21, 'Dương Quốc Anh', '0951112225', '1998-09-14', 'male', 'Hải Châu, Đà Nẵng', '/uploads/avatars/duong-quoc-anh.jpg', 'Giáo viên tiếng Anh IELTS 8.0 với 4 năm kinh nghiệm giảng dạy.', '2026-11-02 08:21:00', '2026-11-02 08:21:00', 'Giáo viên Tiếng Anh', 'dn'),
(14, 22, 'Lý Thanh Hà', '0951112226', '2001-10-10', 'female', 'Bình Thạnh, TP. Hồ Chí Minh', '/uploads/avatars/ly-thanh-ha.jpg', 'Chuyên viên Digital Marketing triển khai chiến dịch đa kênh.', '2026-11-02 08:26:00', '2026-11-02 08:26:00', 'Digital Marketing Executive', 'hcm'),
(15, 23, 'Trương Văn Hùng', '0951112227', '1997-06-22', 'male', 'Núi Thành, Quảng Nam', '/uploads/avatars/truong-van-hung.jpg', 'Kỹ sư cơ khí chế tạo thành thạo SolidWorks, AutoCAD và quy trình CNC.', '2026-11-02 08:31:00', '2026-11-02 08:31:00', 'Kỹ sư Cơ khí Chế tạo', 'dn'),
(16, 24, 'Phan Ngọc Linh', '0951112228', '2001-01-18', 'female', 'Quận 3, TP. Hồ Chí Minh', '/uploads/avatars/phan-ngoc-linh.jpg', 'Graphic Designer chuyên thiết kế nhận diện thương hiệu và ấn phẩm truyền thông.', '2026-11-02 08:36:00', '2026-11-02 08:36:00', 'Graphic Designer', 'hcm'),
(17, 25, 'Vũ Đức Thành', '0951112229', '1999-11-03', 'male', 'Hai Bà Trưng, Hà Nội', '/uploads/avatars/vu-duc-thanh.jpg', 'Chuyên viên quan hệ khách hàng doanh nghiệp và thẩm định tín dụng.', '2026-11-02 08:41:00', '2026-11-02 08:41:00', 'Chuyên viên Tín dụng', 'hn'),
(18, 26, 'Hoàng Thùy Trang', '0951112230', '2000-03-27', 'female', 'Tân Bình, TP. Hồ Chí Minh', '/uploads/avatars/hoang-thuy-trang.jpg', 'Chuyên viên tuyển dụng và nhân sự tổng hợp C&B.', '2026-11-02 08:46:00', '2026-11-02 08:46:00', 'Chuyên viên Nhân sự', 'hcm'),
(19, 27, 'Đinh Trung Kiên', '0951112231', '1996-08-08', 'male', 'Đống Đa, Hà Nội', '/uploads/avatars/dinh-trung-kien.jpg', 'Quản lý vận hành chuỗi nhà hàng ẩm thực Âu - Á.', '2026-11-02 08:51:00', '2026-11-02 08:51:00', 'Quản lý Nhà hàng', 'hn'),
(20, 28, 'Trịnh Minh Châu', '0951112232', '2000-05-11', 'female', 'Sơn Trà, Đà Nẵng', '/uploads/avatars/trinh-minh-chau.jpg', 'Chuyên viên điều hành tour và quản lý lễ tân khách sạn 5 sao.', '2026-11-02 08:56:00', '2026-11-02 08:56:00', 'Điều hành Du lịch & Khách sạn', 'dn'),
(21, 29, 'Mai Xuân Trường', '0951112233', '1999-04-30', 'male', 'Long Xuyên, An Giang', '/uploads/avatars/mai-xuan-truong.jpg', 'Kỹ sư nông học chuyên canh tác lúa chất lượng cao và bảo vệ thực vật.', '2026-11-02 09:01:00', '2026-11-02 09:01:00', 'Kỹ sư Nông nghiệp', 'ct'),
(22, 30, 'Lâm Phương Thảo', '0951112234', '2001-09-09', 'female', 'Quận 1, TP. Hồ Chí Minh', '/uploads/avatars/lam-phuong-thao.jpg', 'Data Analyst sử dụng Python, SQL và Power BI phân tích dữ liệu kinh doanh.', '2026-11-02 09:06:00', '2026-11-02 09:06:00', 'Data Analyst', 'hcm'),
(23, 31, 'Châu Tuấn Anh', '0951112235', '1998-12-12', 'male', 'Nam Từ Liêm, Hà Nội', '/uploads/avatars/chau-tuan-anh.jpg', 'Backend Developer chuyên Java Spring Boot, .NET Core và hệ thống phân tán.', '2026-11-02 09:11:00', '2026-11-02 09:11:00', 'Senior Backend Developer', 'hn'),
(24, 32, 'Tôn Nữ Quỳnh Như', '0951112236', '2000-07-07', 'female', 'Quận 1, TP. Hồ Chí Minh', '/uploads/avatars/ton-nu-quynh-nhu.jpg', 'Trợ lý kiểm toán báo cáo tài chính theo chuẩn mực VAS và IFRS.', '2026-11-02 09:16:00', '2026-11-02 09:16:00', 'Kiểm toán viên', 'hcm'),
(25, 33, 'Hồ Mạnh Cường', '0951112237', '1997-02-14', 'male', 'Ba Đình, Hà Nội', '/uploads/avatars/ho-manh-cuong.jpg', 'Kiến trúc sư chủ trì thiết kế công trình dân dụng và nội thất cao cấp.', '2026-11-02 09:21:00', '2026-11-02 09:21:00', 'Kiến trúc sư', 'hn'),
(26, 34, 'Lương Bảo Ngọc', '0951112238', '2002-10-20', 'female', 'Thanh Xuân, Hà Nội', '/uploads/avatars/luong-bao-ngoc.jpg', 'Content Creator & Quản trị kênh truyền thông mạng xã hội.', '2026-11-02 09:26:00', '2026-11-02 09:26:00', 'Content Creator', 'hn'),
(27, 35, 'Tạ Quang Huy', '0951112239', '2000-01-25', 'male', 'Lê Chân, Hải Phòng', '/uploads/avatars/ta-quang-huy.jpg', 'Chuyên viên xuất nhập khẩu, khai báo hải quan và điều phối logistics.', '2026-11-02 09:31:00', '2026-11-02 09:31:00', 'Chuyên viên Logistics', 'hp'),
(28, 36, 'Cao Thị Yến', '0951112240', '2001-06-16', 'female', 'Quận 10, TP. Hồ Chí Minh', '/uploads/avatars/cao-thi-yen.jpg', 'Dược sĩ đại học chuyên tư vấn dược lâm sàng và quản lý nhà thuốc.', '2026-11-02 09:36:00', '2026-11-02 09:36:00', 'Dược sĩ Tư vấn', 'hcm');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_preferences`
--

CREATE TABLE `candidate_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_preferences`
--

INSERT INTO `candidate_preferences` (`id`, `candidate_id`, `settings`, `created_at`, `updated_at`) VALUES
(1, 9, '{\"desired_salary_min\": 30000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(2, 10, '{\"desired_salary_min\": 15000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(3, 11, '{\"desired_salary_min\": 20000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(4, 12, '{\"desired_salary_min\": 18000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(5, 13, '{\"desired_salary_min\": 22000000, \"employment_type\": \"full_time\", \"remote\": true, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(6, 14, '{\"desired_salary_min\": 14000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(7, 15, '{\"desired_salary_min\": 17000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(8, 16, '{\"desired_salary_min\": 14000000, \"employment_type\": \"full_time\", \"remote\": true, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(9, 17, '{\"desired_salary_min\": 16000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(10, 18, '{\"desired_salary_min\": 15000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(11, 19, '{\"desired_salary_min\": 18000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(12, 20, '{\"desired_salary_min\": 13000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(13, 21, '{\"desired_salary_min\": 14000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(14, 22, '{\"desired_salary_min\": 18000000, \"employment_type\": \"full_time\", \"remote\": true, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(15, 23, '{\"desired_salary_min\": 28000000, \"employment_type\": \"full_time\", \"remote\": true, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(16, 24, '{\"desired_salary_min\": 16000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(17, 25, '{\"desired_salary_min\": 22000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(18, 26, '{\"desired_salary_min\": 12000000, \"employment_type\": \"full_time\", \"remote\": true, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(19, 27, '{\"desired_salary_min\": 15000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00'),
(20, 28, '{\"desired_salary_min\": 13000000, \"employment_type\": \"full_time\", \"remote\": false, \"email_alert\": true}', '2026-11-02 09:40:00', '2026-11-02 09:40:00');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_skills`
--

CREATE TABLE `candidate_skills` (
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `proficiency_level` enum('beginner','intermediate','advanced','expert') NOT NULL DEFAULT 'beginner',
  `years_experience` decimal(4,1) NOT NULL DEFAULT 0.0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_skills`
--

INSERT INTO `candidate_skills` (`candidate_id`, `skill_id`, `proficiency_level`, `years_experience`, `created_at`) VALUES
(1, 1, 'advanced', 2.0, '2026-08-29 11:12:15'),
(1, 2, 'intermediate', 2.0, '2026-08-29 11:12:15'),
(1, 3, 'intermediate', 1.0, '2026-08-29 11:12:15'),
(1, 4, 'advanced', 2.0, '2026-08-29 11:12:15'),
(1, 5, 'advanced', 2.0, '2026-08-29 11:12:15'),
(1, 6, 'intermediate', 1.0, '2026-08-29 11:12:15'),
(1, 7, 'intermediate', 1.0, '2026-08-29 11:12:15'),
(2, 1, 'advanced', 2.0, '2026-08-29 11:12:27'),
(2, 2, 'advanced', 2.0, '2026-08-29 11:12:27'),
(2, 3, 'advanced', 2.0, '2026-08-29 11:12:27'),
(2, 10, 'advanced', 2.0, '2026-08-29 11:12:27'),
(2, 11, 'intermediate', 1.0, '2026-08-29 11:12:27'),
(2, 12, 'intermediate', 1.0, '2026-08-29 11:12:27'),
(2, 15, 'advanced', 2.0, '2026-08-29 11:12:27'),
(3, 4, 'expert', 4.0, '2026-08-29 11:12:40'),
(3, 5, 'advanced', 4.0, '2026-08-29 11:12:40'),
(3, 6, 'expert', 3.0, '2026-08-29 11:12:40'),
(3, 7, 'advanced', 4.0, '2026-08-29 11:12:40'),
(3, 8, 'intermediate', 2.0, '2026-08-29 11:12:40'),
(3, 9, 'advanced', 3.0, '2026-08-29 11:12:40'),
(4, 1, 'advanced', 2.0, '2026-08-29 11:12:54'),
(4, 2, 'advanced', 2.0, '2026-08-29 11:12:54'),
(4, 3, 'intermediate', 1.0, '2026-08-29 11:12:54'),
(4, 11, 'intermediate', 1.0, '2026-08-29 11:12:54'),
(4, 12, 'advanced', 2.0, '2026-08-29 11:12:54'),
(4, 15, 'expert', 3.0, '2026-08-29 11:12:54'),
(5, 1, 'advanced', 3.0, '2026-08-29 11:13:08'),
(5, 2, 'advanced', 3.0, '2026-08-29 11:13:08'),
(5, 3, 'advanced', 3.0, '2026-08-29 11:13:08'),
(5, 4, 'advanced', 2.0, '2026-08-29 11:13:08'),
(5, 5, 'advanced', 2.0, '2026-08-29 11:13:08'),
(5, 6, 'advanced', 2.0, '2026-08-29 11:13:08'),
(5, 7, 'advanced', 3.0, '2026-08-29 11:13:08'),
(5, 9, 'advanced', 2.0, '2026-08-29 11:13:08'),
(5, 10, 'advanced', 2.0, '2026-08-29 11:13:08'),
(9, 22, 'intermediate', 3.0, '2026-11-02 09:45:00'),
(9, 30, 'expert', 4.0, '2026-11-02 09:45:00'),
(10, 16, 'advanced', 3.0, '2026-11-02 09:45:00'),
(10, 17, 'expert', 3.0, '2026-11-02 09:45:00'),
(11, 23, 'expert', 5.0, '2026-11-02 09:45:00'),
(11, 35, 'advanced', 3.0, '2026-11-02 09:45:00'),
(12, 22, 'advanced', 3.0, '2026-11-02 09:45:00'),
(12, 25, 'advanced', 3.0, '2026-11-02 09:45:00'),
(13, 22, 'expert', 4.0, '2026-11-02 09:45:00'),
(13, 26, 'advanced', 3.0, '2026-11-02 09:45:00'),
(14, 19, 'advanced', 2.0, '2026-11-02 09:45:00'),
(14, 20, 'advanced', 2.0, '2026-11-02 09:45:00'),
(15, 23, 'advanced', 4.0, '2026-11-02 09:45:00'),
(15, 24, 'expert', 4.0, '2026-11-02 09:45:00'),
(16, 15, 'advanced', 2.0, '2026-11-02 09:45:00'),
(16, 20, 'intermediate', 2.0, '2026-11-02 09:45:00'),
(17, 18, 'advanced', 2.0, '2026-11-02 09:45:00'),
(17, 27, 'advanced', 3.0, '2026-11-02 09:45:00'),
(18, 16, 'advanced', 2.5, '2026-11-02 09:45:00'),
(18, 21, 'advanced', 2.5, '2026-11-02 09:45:00'),
(19, 26, 'advanced', 5.0, '2026-11-02 09:45:00'),
(19, 28, 'expert', 5.0, '2026-11-02 09:45:00'),
(20, 22, 'advanced', 2.5, '2026-11-02 09:45:00'),
(20, 28, 'advanced', 2.5, '2026-11-02 09:45:00'),
(21, 29, 'expert', 3.0, '2026-11-02 09:45:00'),
(21, 31, 'intermediate', 2.0, '2026-11-02 09:45:00'),
(22, 13, 'advanced', 2.0, '2026-11-02 09:45:00'),
(22, 34, 'advanced', 2.0, '2026-11-02 09:45:00'),
(23, 14, 'expert', 4.0, '2026-11-02 09:45:00'),
(23, 33, 'advanced', 3.0, '2026-11-02 09:45:00'),
(24, 16, 'expert', 2.0, '2026-11-02 09:45:00'),
(24, 18, 'advanced', 2.0, '2026-11-02 09:45:00'),
(25, 15, 'advanced', 3.0, '2026-11-02 09:45:00'),
(25, 23, 'expert', 5.0, '2026-11-02 09:45:00'),
(26, 19, 'intermediate', 1.5, '2026-11-02 09:45:00'),
(26, 20, 'advanced', 1.5, '2026-11-02 09:45:00'),
(27, 22, 'intermediate', 2.0, '2026-11-02 09:45:00'),
(27, 31, 'advanced', 2.0, '2026-11-02 09:45:00'),
(28, 26, 'advanced', 1.5, '2026-11-02 09:45:00'),
(28, 30, 'advanced', 1.5, '2026-11-02 09:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(500) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `company_size` enum('1-10','11-50','51-200','201-500','501-1000','1000+') DEFAULT NULL,
  `status` enum('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tax_id` varchar(32) DEFAULT NULL,
  `verification_status` varchar(32) NOT NULL DEFAULT 'pending',
  `business_license_path` varchar(500) DEFAULT NULL,
  `verification_feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `user_id`, `name`, `logo`, `description`, `website`, `email`, `phone`, `address`, `company_size`, `status`, `created_at`, `updated_at`, `tax_id`, `verification_status`, `business_license_path`, `verification_feedback`) VALUES
(1, 6, 'TechViet Solutions', '/uploads/logos/techviet.png', 'Công ty phát triển phần mềm và giải pháp công nghệ.', 'https://techviet.example.com', 'hr@techviet.com', '0241111111', 'Cầu Giấy, Hà Nội', '51-200', 'approved', '2026-08-29 11:10:17', '2026-08-29 11:10:17', NULL, 'pending', NULL, NULL),
(2, 7, 'GreenCloud Technology', '/uploads/logos/greencloud.png', 'Công ty cung cấp nền tảng Cloud và SaaS.', 'https://greencloud.example.com', 'hr@greencloud.com', '0242222222', 'Nam Từ Liêm, Hà Nội', '201-500', 'approved', '2026-08-29 11:10:17', '2026-08-29 11:10:17', NULL, 'pending', NULL, NULL),
(3, 8, 'FinTech Vietnam', '/uploads/logos/fintechvn.png', 'Công ty phát triển các sản phẩm công nghệ tài chính.', 'https://fintechvn.example.com', 'hr@fintechvn.com', '0283333333', 'Quận 1, TP. Hồ Chí Minh', '51-200', 'approved', '2026-08-29 11:10:17', '2026-08-29 11:10:17', NULL, 'pending', NULL, NULL),
(4, 9, 'DesignHub Studio', '/uploads/logos/designhub.png', 'Studio chuyên thiết kế UI/UX và sản phẩm số.', 'https://designhub.example.com', 'hr@designhub.com', '0284444444', 'Quận 3, TP. Hồ Chí Minh', '11-50', 'approved', '2026-08-29 11:10:17', '2026-08-29 11:10:17', NULL, 'pending', NULL, NULL),
(5, 10, 'EduTech Vietnam', '/uploads/logos/edutech.png', 'Nền tảng công nghệ giáo dục trực tuyến.', 'https://edutech.example.com', 'hr@edutech.com', '0245555555', 'Đống Đa, Hà Nội', '51-200', 'approved', '2026-08-29 11:10:17', '2026-08-29 11:10:17', NULL, 'pending', NULL, NULL),
(6, 13, 'FPT SoftWare', NULL, 'Công ty fake', NULL, 'dohuyenhr@gmail.com', '0962131681', 'Hà Nội', NULL, 'pending', '2026-11-01 08:15:10', '2026-11-28 05:09:32', '9384775929', 'verified', NULL, NULL),
(7, 16, 'Công ty Cổ phần Công nghệ Quốc tế MH Solution', NULL, 'Kinhdoanh@mhsolution.vn', NULL, 'hanghr@gmail.com', '0983298403', '1/12 Dịch Vọng Hậu, Cầu Giấy, Hà Nội', NULL, 'pending', '2026-11-22 17:59:48', '2026-11-29 02:54:56', '0109149713', 'verified', NULL, NULL),
(8, 37, 'Bệnh viện Đa khoa Quốc tế Thu Cúc', '/uploads/logos/thucuc.png', 'Hệ thống y tế chất lượng cao với đội ngũ bác sĩ chuyên khoa đầu ngành.', 'https://benhvienthucuc.vn', 'hr@thucuchospital.vn', '02438355555', '286 Thụy Khuê, Tây Hồ, Hà Nội', '1000+', 'approved', '2026-11-02 10:01:00', '2026-11-02 10:01:00', '0102624215', 'verified', NULL, NULL),
(9, 38, 'Hệ thống Anh ngữ Quốc tế IELTS Fighter', '/uploads/logos/ieltsfighter.png', 'Hệ thống đào tạo tiếng Anh và luyện thi IELTS hàng đầu Việt Nam.', 'https://ielts-fighter.com', 'hr@ieltsfighter.vn', '02466584565', 'Cầu Giấy, Hà Nội', '501-1000', 'approved', '2026-11-02 10:06:00', '2026-11-02 10:06:00', '0107428561', 'verified', NULL, NULL),
(10, 39, 'Ngân hàng TMCP Á Châu (ACB)', '/uploads/logos/acb.png', 'Ngân hàng thương mại cổ phần bán lẻ hàng đầu tại Việt Nam.', 'https://acb.com.vn', 'hr@acb.com.vn', '02839290999', 'Quận 3, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 10:11:00', '2026-11-02 10:11:00', '0301452923', 'verified', NULL, NULL),
(11, 40, 'Công ty TNHH Kiểm toán Deloitte Việt Nam', '/uploads/logos/deloitte.png', 'Hãng kiểm toán, tư vấn thuế và tài chính thuộc nhóm Big4 toàn cầu.', 'https://deloitte.com/vn', 'hr@deloittevn.com', '02462883568', 'Đống Đa, Hà Nội', '1000+', 'approved', '2026-11-02 10:16:00', '2026-11-02 10:16:00', '0100112500', 'verified', NULL, NULL),
(12, 41, 'Công ty Luật TNHH Vilaf Hồng Đức', '/uploads/logos/vilaf.png', 'Công ty luật thương mại hàng đầu tư vấn đầu tư, M&A và tranh tụng.', 'https://vilaf.com.vn', 'hr@vilaf.com.vn', '02838277300', 'Quận 1, TP. Hồ Chí Minh', '51-200', 'approved', '2026-11-02 10:21:00', '2026-11-02 10:21:00', '0302561420', 'verified', NULL, NULL),
(13, 42, 'Tập đoàn Xây dựng Hòa Bình', '/uploads/logos/hoabinh.png', 'Tổng thầu thi công xây dựng các công trình dân dụng và hạ tầng quy mô lớn.', 'https://hbcg.vn', 'hr@hbcg.vn', '02839325030', 'Quận 3, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 10:26:00', '2026-11-02 10:26:00', '0302158498', 'verified', NULL, NULL),
(14, 43, 'Tập đoàn Cơ khí Chế tạo Thaco Industries', '/uploads/logos/thaco.png', 'Tổ hợp sản xuất cơ khí và công nghiệp hỗ trợ quy mô lớn.', 'https://thacoindustries.com', 'hr@thacoindustries.vn', '02353567161', 'Núi Thành, Quảng Nam', '1000+', 'approved', '2026-11-02 10:31:00', '2026-11-02 10:31:00', '4000834125', 'verified', NULL, NULL),
(15, 44, 'Tập đoàn Khách sạn Mường Thanh', '/uploads/logos/muongthanh.png', 'Chuỗi khách sạn tư nhân lớn nhất Đông Dương trải dài khắp cả nước.', 'https://muongthanh.com', 'hr@muongthanh.vn', '02437871555', 'Hoàng Mai, Hà Nội', '1000+', 'approved', '2026-11-02 10:36:00', '2026-11-02 10:36:00', '0106011932', 'verified', NULL, NULL),
(16, 45, 'Tập đoàn Ẩm thực Golden Gate (GGG)', '/uploads/logos/goldengate.png', 'Đơn vị tiên phong vận hành hơn 20 thương hiệu chuỗi nhà hàng tại Việt Nam.', 'https://ggg.com.vn', 'hr@ggg.com.vn', '02432223000', 'Cầu Giấy, Hà Nội', '1000+', 'approved', '2026-11-02 10:41:00', '2026-11-02 10:41:00', '0102721191', 'verified', NULL, NULL),
(17, 46, 'Công ty Cổ phần Tập đoàn Lộc Trời', '/uploads/logos/loctroi.png', 'Tập đoàn dịch vụ nông nghiệp, giống cây trồng và lương thực hàng đầu.', 'https://loctroi.vn', 'hr@loctroi.vn', '02963856299', 'Long Xuyên, An Giang', '1000+', 'approved', '2026-11-02 10:46:00', '2026-11-02 10:46:00', '1600192619', 'verified', NULL, NULL),
(18, 47, 'Công ty Truyền thông Ogilvy Việt Nam', '/uploads/logos/ogilvy.png', 'Agency sáng tạo, truyền thông tích hợp và xây dựng thương hiệu toàn cầu.', 'https://ogilvy.com', 'hr@ogilvyvn.com', '02838219529', 'Quận 1, TP. Hồ Chí Minh', '201-500', 'approved', '2026-11-02 10:51:00', '2026-11-02 10:51:00', '0301849302', 'verified', NULL, NULL),
(19, 48, 'Viettel Software', '/uploads/logos/viettel-sw.png', 'Đơn vị phát triển giải pháp phần mềm và chuyển đổi số hàng đầu.', 'https://viettelsoftware.vn', 'hr@viettelsoftware.vn', '02462660101', 'Nam Từ Liêm, Hà Nội', '1000+', 'approved', '2026-11-02 10:56:00', '2026-11-02 10:56:00', '0100109106', 'verified', NULL, NULL),
(20, 49, 'Công ty Cổ phần MISA', '/uploads/logos/misa.png', 'Doanh nghiệp cung cấp nền tảng quản trị tài chính và kế toán số.', 'https://misa.vn', 'hr@misa.vn', '02437959595', 'Cầu Giấy, Hà Nội', '1000+', 'approved', '2026-11-02 11:01:00', '2026-11-02 11:01:00', '0101243150', 'verified', NULL, NULL),
(21, 50, 'Công ty Cổ phần TopCV Việt Nam', '/uploads/logos/topcv.png', 'Nền tảng công nghệ nhân sự HR Tech hàng đầu tại Việt Nam.', 'https://topcv.vn', 'hr@topcv.vn', '02466805588', 'Thanh Xuân, Hà Nội', '201-500', 'approved', '2026-11-02 11:06:00', '2026-11-02 11:06:00', '0107307178', 'verified', NULL, NULL),
(22, 51, 'Công ty Cổ phần Xây dựng Kiến trúc AA', '/uploads/logos/aacorp.png', 'Công ty thiết kế kiến trúc và thi công nội thất khách sạn, resort cao cấp.', 'https://aacorporation.com', 'hr@aacorp.com.vn', '02838234946', 'Quận 1, TP. Hồ Chí Minh', '501-1000', 'approved', '2026-11-02 11:11:00', '2026-11-02 11:11:00', '0301446936', 'verified', NULL, NULL),
(23, 52, 'Hệ thống Nhà thuốc FPT Long Châu', '/uploads/logos/longchau.png', 'Chuỗi bán lẻ dược phẩm và chăm sóc sức khỏe phủ sóng 63 tỉnh thành.', 'https://nhathuoclongchau.com.vn', 'hr@nhathuoclongchau.com.vn', '02873023456', 'Quận 10, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 11:16:00', '2026-11-02 11:16:00', '0315275368', 'verified', NULL, NULL),
(24, 53, 'Công ty Cổ phần Du lịch Vietravel', '/uploads/logos/vietravel.png', 'Doanh nghiệp lữ hành quốc tế và tổ chức sự kiện hàng đầu Việt Nam.', 'https://vietravel.com', 'hr@vietravel.com', '02838228898', 'Quận 3, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 11:21:00', '2026-11-02 11:21:00', '0300465937', 'verified', NULL, NULL),
(25, 54, 'Công ty Cổ phần Sữa Việt Nam (Vinamilk)', '/uploads/logos/vinamilk.png', 'Doanh nghiệp dinh dưỡng, trang trại bò sữa và chuỗi cung ứng hàng đầu.', 'https://vinamilk.com.vn', 'hr@vinamilk.com.vn', '02854155555', 'Quận 7, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 11:26:00', '2026-11-02 11:26:00', '0300588569', 'verified', NULL, NULL),
(26, 55, 'Công ty TNHH ManpowerGroup Việt Nam', '/uploads/logos/manpower.png', 'Đơn vị cung cấp giải pháp nhân sự, tuyển dụng và quản trị hành chính toàn cầu.', 'https://manpower.com.vn', 'hr@manpower.vn', '02439744574', 'Hai Bà Trưng, Hà Nội', '201-500', 'approved', '2026-11-02 11:31:00', '2026-11-02 11:31:00', '0305528412', 'verified', NULL, NULL),
(27, 56, 'VNG Corporation', '/uploads/logos/vng.png', 'Tập đoàn công nghệ dẫn đầu về sản phẩm số, thanh toán và điện toán đám mây.', 'https://vng.com.vn', 'hr@vng.com.vn', '02839623888', 'Quận 7, TP. Hồ Chí Minh', '1000+', 'approved', '2026-11-02 11:36:00', '2026-11-02 11:36:00', '0303490096', 'verified', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cvs`
--

CREATE TABLE `cvs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `builder_data` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cvs`
--

INSERT INTO `cvs` (`id`, `candidate_id`, `file_name`, `file_path`, `file_type`, `file_size`, `is_default`, `created_at`, `updated_at`, `builder_data`) VALUES
(1, 1, 'NguyenVanAn_CV.pdf', '/uploads/cvs/nguyen-van-an-cv.pdf', 'application/pdf', 245760, 1, '2026-08-29 11:15:40', '2026-08-29 11:15:40', NULL),
(2, 2, 'TranThiBinh_CV.pdf', '/uploads/cvs/tran-thi-binh-cv.pdf', 'application/pdf', 287450, 1, '2026-08-29 11:15:40', '2026-08-29 11:15:40', NULL),
(3, 3, 'LeVanCuong_CV.pdf', '/uploads/cvs/le-van-cuong-cv.pdf', 'application/pdf', 312500, 1, '2026-08-29 11:15:40', '2026-08-29 11:15:40', NULL),
(4, 4, 'PhamThiDung_CV.pdf', '/uploads/cvs/pham-thi-dung-cv.pdf', 'application/pdf', 298700, 1, '2026-08-29 11:15:40', '2026-08-29 11:15:40', NULL),
(5, 5, 'HoangVanDuc_CV.pdf', '/uploads/cvs/hoang-van-duc-cv.pdf', 'application/pdf', 330200, 1, '2026-08-29 11:15:40', '2026-08-29 11:15:40', NULL),
(6, 6, 'Bai tap 4B.docx', 'candidate-cvs/ZtInWIPliBOc8tc6A6Wsnk5VZY582ia46iX5mKyS.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 418488, 0, '2026-10-31 21:11:55', '2026-11-28 11:51:01', NULL),
(7, 6, 'CV_DoThiThuHuyen_TTSLaptrinh.pdf', 'candidate-cvs/ivjAA2vvJGX9U9aLCa60ZVsOhVsG60EsjpR1bP01.pdf', 'application/pdf', 199026, 1, '2026-11-28 04:47:30', '2026-11-28 11:51:01', NULL),
(8, 6, 'Đỗ Thị Thu Huyền - Thực tập sinh', 'builder-data', 'archhire-builder', 0, 0, '2026-11-28 04:52:32', '2026-11-28 04:54:29', '{\"name\":\"Đỗ Thị Thu Huyền\",\"title\":\"Thực tập sinh\",\"email\":\"dohuyen09112005@gmail.com\",\"phone\":\"0962131681\",\"address\":\"Thiên Lộc, Hà Nội\",\"objective\":\"Tôi muốn tìm việc PHP\",\"experienceTitle\":\"Web\",\"company\":\"TNHH 1 thành viên\",\"experiencePeriod\":\"2026- nay\",\"experienceLocation\":\"Hà Nội\",\"experienceDescription\":\"Chưa có kinh nghiệp làm việc\",\"school\":\"Trường Đại học Sư phạm Hà Nội\",\"major\":\"Công nghệ thông tin\",\"educationPeriod\":\"2022- nay\",\"educationNote\":\"Giải 3 Nghiệp vụ Sư Phạm 2026 chủ đề \\\"Xây dựng ứng dụng AI\\\"\",\"skills\":\"HTML, CSS, JS, PHP, JAVA, C++\"}'),
(9, 6, 'CV_DoThiThuHuyen_BusinessAnalystIntern.pdf', 'candidate-cvs/mZ9Lpnrj03bRxTbDdLrWI5mjqVK3GLW2rYquH1MQ.pdf', 'application/pdf', 272581, 0, '2026-11-29 02:57:02', '2026-11-29 02:57:02', NULL),
(10, 9, 'CV_NguyenTuanMinh_BacSi.pdf', '/uploads/cvs/cv-nguyen-tuan-minh.pdf', 'application/pdf', 310200, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(11, 10, 'CV_DangThuLan_KeToan.pdf', '/uploads/cvs/cv-dang-thu-lan.pdf', 'application/pdf', 265400, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(12, 11, 'CV_BuiHoangNam_KySuXayDung.pdf', '/uploads/cvs/cv-bui-hoang-nam.pdf', 'application/pdf', 342100, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(13, 12, 'CV_NgoThiMai_PhapChe.pdf', '/uploads/cvs/cv-ngo-thi-mai.pdf', 'application/pdf', 278900, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(14, 13, 'CV_DuongQuocAnh_GiaoVienIELTS.pdf', '/uploads/cvs/cv-duong-quoc-anh.pdf', 'application/pdf', 290500, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(15, 14, 'CV_LyThanhHa_Marketing.pdf', '/uploads/cvs/cv-ly-thanh-ha.pdf', 'application/pdf', 254300, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(16, 15, 'CV_TruongVanHung_KySuCoKhi.pdf', '/uploads/cvs/cv-truong-van-hung.pdf', 'application/pdf', 318700, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(17, 16, 'CV_PhanNgocLinh_Designer.pdf', '/uploads/cvs/cv-phan-ngoc-linh.pdf', 'application/pdf', 412000, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(18, 17, 'CV_VuDucThanh_TinDung.pdf', '/uploads/cvs/cv-vu-duc-thanh.pdf', 'application/pdf', 281600, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(19, 18, 'CV_HoangThuyTrang_HR.pdf', '/uploads/cvs/cv-hoang-thuy-trang.pdf', 'application/pdf', 269000, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(20, 19, 'CV_DinhTrungKien_QuanLyNhaHang.pdf', '/uploads/cvs/cv-dinh-trung-kien.pdf', 'application/pdf', 295400, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(21, 20, 'CV_TrinhMinhChau_DuLichKhachSan.pdf', '/uploads/cvs/cv-trinh-minh-chau.pdf', 'application/pdf', 274800, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(22, 21, 'CV_MaiXuanTruong_KySuNongNghiep.pdf', '/uploads/cvs/cv-mai-xuan-truong.pdf', 'application/pdf', 288300, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(23, 22, 'CV_LamPhuongThao_DataAnalyst.pdf', '/uploads/cvs/cv-lam-phuong-thao.pdf', 'application/pdf', 301500, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(24, 23, 'CV_ChauTuanAnh_JavaBackend.pdf', '/uploads/cvs/cv-chau-tuan-anh.pdf', 'application/pdf', 315200, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(25, 24, 'CV_TonNuQuynhNhu_KiemToan.pdf', '/uploads/cvs/cv-ton-nu-quynh-nhu.pdf', 'application/pdf', 260100, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(26, 25, 'CV_HoManhCuong_KienTrucSu.pdf', '/uploads/cvs/cv-ho-manh-cuong.pdf', 'application/pdf', 450800, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(27, 26, 'CV_LuongBaoNgoc_ContentCreator.pdf', '/uploads/cvs/cv-luong-bao-ngoc.pdf', 'application/pdf', 279400, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(28, 27, 'CV_TaQuangHuy_Logistics.pdf', '/uploads/cvs/cv-ta-quang-huy.pdf', 'application/pdf', 292700, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL),
(29, 28, 'CV_CaoThiYen_DuocSi.pdf', '/uploads/cvs/cv-cao-thi-yen.pdf', 'application/pdf', 268900, 1, '2026-11-02 10:00:00', '2026-11-02 10:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `educations`
--

CREATE TABLE `educations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `school` varchar(255) NOT NULL,
  `major` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `educations`
--

INSERT INTO `educations` (`id`, `candidate_id`, `school`, `major`, `start_date`, `end_date`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Đại học Công nghệ Hà Nội', 'Kỹ thuật phần mềm', '2020-09-01', '2024-06-30', 'Tập trung vào phát triển phần mềm và cơ sở dữ liệu.', '2026-08-29 11:15:19', '2026-08-29 11:15:19'),
(2, 2, 'Đại học Thương mại', 'Công nghệ thông tin', '2019-09-01', '2023-06-30', 'Chuyên ngành phát triển ứng dụng web.', '2026-08-29 11:15:19', '2026-08-29 11:15:19'),
(3, 3, 'Đại học Bách khoa Đà Nẵng', 'Khoa học máy tính', '2018-09-01', '2022-06-30', 'Tập trung vào lập trình backend và hệ thống.', '2026-08-29 11:15:19', '2026-08-29 11:15:19'),
(4, 4, 'Đại học Kiến trúc TP.HCM', 'Thiết kế đồ họa', '2020-09-01', '2024-06-30', 'Thiết kế giao diện và sản phẩm số.', '2026-08-29 11:15:19', '2026-08-29 11:15:19'),
(5, 5, 'Đại học FPT', 'Kỹ thuật phần mềm', '2019-09-01', '2023-06-30', 'Phát triển web và hệ thống phần mềm.', '2026-08-29 11:15:19', '2026-08-29 11:15:19'),
(6, 9, 'Đại học Y Hà Nội', 'Bác sĩ Đa khoa', '2015-09-01', '2021-06-30', 'Tốt nghiệp loại Giỏi hệ Bác sĩ Đa khoa.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(7, 10, 'Học viện Tài chính', 'Kế toán Doanh nghiệp', '2018-09-01', '2022-06-30', 'Chuyên sâu kế toán tài chính và thuế doanh nghiệp.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(8, 11, 'Đại học Xây dựng Hà Nội', 'Kỹ thuật Xây dựng Dân dụng', '2016-09-01', '2021-06-30', 'Kết cấu công trình cao tầng và quản lý thi công.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(9, 12, 'Đại học Luật Hà Nội', 'Luật Kinh tế', '2017-09-01', '2021-06-30', 'Chuyên ngành Luật Thương mại Quốc tế.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(10, 13, 'Đại học Ngoại ngữ - ĐHQGHN', 'Sư phạm Tiếng Anh', '2016-09-01', '2020-06-30', 'Tốt nghiệp loại Xuất sắc, đạt IELTS 8.0.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(11, 14, 'Đại học Kinh tế TP.HCM (UEH)', 'Marketing', '2019-09-01', '2023-06-30', 'Chuyên ngành Truyền thông Marketing tích hợp.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(12, 15, 'Đại học Bách khoa Đà Nẵng', 'Kỹ thuật Cơ khí Chế tạo', '2015-09-01', '2020-06-30', 'Thiết kế máy và công nghệ gia công CNC.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(13, 16, 'Đại học Mỹ thuật Công nghiệp', 'Thiết kế Đồ họa', '2019-09-01', '2023-06-30', 'Thiết kế nhận diện thương hiệu và minh họa số.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(14, 17, 'Học viện Ngân hàng', 'Tài chính – Ngân hàng', '2017-09-01', '2021-06-30', 'Nghiệp vụ ngân hàng thương mại và thẩm định tín dụng.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(15, 18, 'Đại học Kinh tế Quốc dân', 'Quản trị Nhân lực', '2018-09-01', '2022-06-30', 'Quản trị nguồn nhân lực và hành vi tổ chức.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(16, 19, 'Đại học Mở Hà Nội', 'Quản trị Dịch vụ Du lịch và Lữ hành', '2014-09-01', '2018-06-30', 'Quản trị vận hành nhà hàng và ẩm thực.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(17, 20, 'Đại học Kinh tế - ĐH Đà Nẵng', 'Quản trị Khách sạn', '2018-09-01', '2022-06-30', 'Quản lý lưu trú và điều hành lữ hành quốc tế.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(18, 21, 'Học viện Nông nghiệp Việt Nam', 'Khoa học Cây trồng', '2017-09-01', '2021-06-30', 'Công nghệ sinh học và bảo vệ thực vật.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(19, 22, 'Đại học Khoa học Tự nhiên - ĐHQG TP.HCM', 'Khoa học Dữ liệu', '2019-09-01', '2023-06-30', 'Phân tích thống kê, khai phá dữ liệu và trực quan hóa.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(20, 23, 'Đại học Công nghệ - ĐHQGHN', 'Khoa học Máy tính', '2016-09-01', '2020-06-30', 'Kiến trúc phần mềm phân tán và hệ thống lớn.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(21, 24, 'Đại học Kinh tế TP.HCM (UEH)', 'Kiểm toán', '2018-09-01', '2022-06-30', 'Kiểm toán báo cáo tài chính và kiểm soát nội bộ.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(22, 25, 'Đại học Kiến trúc Hà Nội', 'Kiến trúc Công trình', '2015-09-01', '2020-06-30', 'Thiết kế kiến trúc công trình công cộng và nội thất.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(23, 26, 'Học viện Báo chí và Tuyên truyền', 'Truyền thông Đa phương tiện', '2020-09-01', '2024-06-30', 'Sản xuất nội dung số và quản trị mạng xã hội.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(24, 27, 'Đại học Ngoại thương', 'Kinh tế Đối ngoại', '2018-09-01', '2022-06-30', 'Thương mại quốc tế, hải quan và logistics.', '2026-11-02 09:50:00', '2026-11-02 09:50:00'),
(25, 28, 'Đại học Y Dược TP.HCM', 'Dược học', '2019-09-01', '2024-06-30', 'Dược lâm sàng và quản lý cung ứng dược phẩm.', '2026-11-02 09:50:00', '2026-11-02 09:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `candidate_id`, `company_name`, `position`, `start_date`, `end_date`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'ABC Software', 'PHP Developer Intern', '2023-06-01', '2024-05-31', 'Phát triển module backend bằng PHP và MySQL.', '2026-08-29 11:15:30', '2026-08-29 11:15:30'),
(2, 2, 'Creative Web', 'Frontend Developer', '2023-07-01', '2025-01-31', 'Phát triển giao diện responsive bằng HTML, CSS và JavaScript.', '2026-08-29 11:15:30', '2026-08-29 11:15:30'),
(3, 3, 'DigiTech', 'Backend Developer', '2022-07-01', NULL, 'Phát triển API và hệ thống backend bằng Laravel.', '2026-08-29 11:15:30', '2026-08-29 11:15:30'),
(4, 4, 'Pixel Studio', 'UI/UX Designer', '2023-01-01', '2025-02-28', 'Thiết kế UI/UX và Design System bằng Figma.', '2026-08-29 11:15:30', '2026-08-29 11:15:30'),
(5, 5, 'Web Solutions', 'Fullstack Developer', '2023-01-01', NULL, 'Phát triển ứng dụng web sử dụng PHP, JavaScript và MySQL.', '2026-08-29 11:15:30', '2026-08-29 11:15:30'),
(6, 9, 'Bệnh viện Bạch Mai', 'Bác sĩ Nội trú', '2021-08-01', '2025-12-31', 'Khám, chẩn đoán và điều trị bệnh nhân khoa Nội tổng hợp.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(7, 10, 'Công ty Thương mại Minh Anh', 'Kế toán Tổng hợp', '2022-08-01', NULL, 'Lập báo cáo tài chính quý/năm và quyết toán thuế doanh nghiệp.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(8, 11, 'Công ty Xây dựng Coteccons', 'Kỹ sư Giám sát Công trường', '2021-07-01', NULL, 'Giám sát thi công phần thân và hoàn thiện dự án chung cư cao tầng.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(9, 12, 'Văn phòng Luật sư YKVN', 'Chuyên viên Pháp lý', '2021-09-01', NULL, 'Soạn thảo hợp đồng thương mại và tư vấn thủ tục đầu tư.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(10, 13, 'Trung tâm Anh ngữ British Council', 'Giáo viên IELTS', '2020-09-01', NULL, 'Giảng dạy các khóa luyện thi IELTS Academic mục tiêu 6.5 - 8.0.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(11, 14, 'Dentsu Redder', 'Digital Marketing Executive', '2023-07-01', NULL, 'Triển khai chiến dịch quảng cáo chuyển đổi cho nhãn hàng FMCG.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(12, 15, 'Công ty Cơ khí Lilama', 'Kỹ sư Thiết kế Cơ khí', '2020-08-01', NULL, 'Thiết kế kết cấu thép và thiết bị dây chuyền công nghiệp.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(13, 16, 'Brand2 Creative Studio', 'Graphic Designer', '2023-08-01', NULL, 'Thiết kế nhận diện thương hiệu và ấn phẩm quảng cáo số.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(14, 17, 'Ngân hàng Techcombank', 'Chuyên viên Quan hệ Khách hàng', '2021-08-01', NULL, 'Thẩm định tín dụng và phát triển danh mục khách hàng SME.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(15, 18, 'Navigos Search', 'Chuyên viên Tuyển dụng', '2022-07-01', NULL, 'Tuyển dụng nhân sự cấp trung đa ngành và quản lý quy trình phỏng vấn.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(16, 19, 'Hệ thống Nhà hàng RedSun ITI', 'Quản lý Nhà hàng', '2019-01-01', NULL, 'Điều hành vận hành nhà hàng, quản lý chi phí và đào tạo nhân viên.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(17, 20, 'Furama Resort Đà Nẵng', 'Giám sát Tiền sảnh', '2022-08-01', NULL, 'Điều phối dịch vụ đón tiếp khách quốc tế và xử lý yêu cầu lưu trú.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(18, 21, 'Công ty Giống cây trồng Miền Nam', 'Kỹ sư Nông học', '2021-08-01', NULL, 'Chuyển giao kỹ thuật canh tác và giám sát vùng nguyên liệu lúa.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(19, 22, 'Shopee Việt Nam', 'Data Analyst', '2023-07-01', NULL, 'Phân tích dữ liệu hành vi người mua và xây dựng dashboard Power BI.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(20, 23, 'FPT Software', 'Senior Java Developer', '2020-08-01', NULL, 'Phát triển hệ thống core banking bằng Java Spring Boot và Microservices.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(21, 24, 'KPMG Việt Nam', 'Trợ lý Kiểm toán', '2022-09-01', NULL, 'Thực hiện kiểm toán báo cáo tài chính cho doanh nghiệp sản xuất và bán lẻ.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(22, 25, 'Công ty Kiến trúc VNCC', 'Kiến trúc sư Chủ trì', '2020-08-01', NULL, 'Chủ trì thiết kế kiến trúc tổ hợp văn phòng và khách sạn cao cấp.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(23, 26, 'Yeah1 Network', 'Content Creator', '2024-07-01', NULL, 'Sản xuất video ngắn TikTok/YouTube và quản trị fanpage thương hiệu.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(24, 27, 'Công ty Logistics Gemadept', 'Chuyên viên Xuất nhập khẩu', '2022-08-01', NULL, 'Khai báo hải quan điện tử và điều phối vận chuyển container quốc tế.', '2026-11-02 09:55:00', '2026-11-02 09:55:00'),
(25, 28, 'Hệ thống Nhà thuốc Pharmacity', 'Dược sĩ Lâm sàng', '2024-07-01', NULL, 'Tư vấn đơn thuốc và quản lý tồn kho dược phẩm tại nhà thuốc.', '2026-11-02 09:55:00', '2026-11-02 09:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `type` enum('online','offline','phone') NOT NULL,
  `location` varchar(500) DEFAULT NULL,
  `meeting_url` varchar(500) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `application_id`, `scheduled_at`, `type`, `location`, `meeting_url`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, '2026-09-10 09:00:00', 'online', NULL, 'https://meet.example.com/frontend-interview', 'Phỏng vấn kỹ thuật Frontend.', 'scheduled', '2026-08-29 11:16:08', '2026-08-29 11:16:08'),
(2, 6, '2026-09-12 14:00:00', 'offline', 'Tầng 10, TechViet Building, Hà Nội', NULL, 'Phỏng vấn kỹ thuật Fullstack.', 'scheduled', '2026-08-29 11:16:08', '2026-08-29 11:16:08'),
(3, 10, '2026-11-30 22:02:00', 'offline', 'Trụ sở chính', NULL, NULL, 'completed', '2026-11-29 03:02:17', '2026-11-29 03:03:36'),
(4, 9, '2026-12-01 09:30:00', 'online', NULL, 'https://meet.google.com/fpt-fullstack-intern', 'Phỏng vấn chuyên môn ReactJS và ASP.NET Core.', 'scheduled', '2026-11-28 04:48:32', '2026-11-28 04:48:32'),
(5, 11, '2026-12-02 09:00:00', 'offline', '286 Thụy Khuê, Tây Hồ, Hà Nội', NULL, 'Phỏng vấn chuyên môn với Hội đồng Y khoa Bệnh viện Thu Cúc.', 'scheduled', '2026-11-15 09:00:00', '2026-11-15 09:00:00'),
(6, 12, '2026-11-20 14:00:00', 'offline', 'Tòa nhà MISA, Cầu Giấy, Hà Nội', NULL, 'Phỏng vấn nghiệp vụ Kế toán tổng hợp và thuế.', 'completed', '2026-11-15 09:30:00', '2026-11-20 16:00:00'),
(7, 13, '2026-12-03 10:00:00', 'offline', '123 Nguyễn Đình Chiểu, Quận 3, TP.HCM', NULL, 'Phỏng vấn kỹ thuật giám sát thi công công trường.', 'scheduled', '2026-11-15 11:00:00', '2026-11-15 11:00:00'),
(8, 14, '2026-12-03 14:30:00', 'offline', 'Tòa nhà HCO, Hoàn Kiếm, Hà Nội', NULL, 'Bài kiểm tra rà soát hợp đồng và phỏng vấn với Luật sư.', 'scheduled', '2026-11-15 14:00:00', '2026-11-15 14:00:00'),
(9, 15, '2026-11-21 09:30:00', 'offline', 'Cơ sở IELTS Fighter Hải Châu, Đà Nẵng', NULL, 'Dạy thử (Demo Teaching) 20 phút kỹ năng Speaking/Writing.', 'completed', '2026-11-15 10:00:00', '2026-11-21 11:00:00'),
(10, 16, '2026-12-04 10:00:00', 'online', NULL, 'https://meet.google.com/ogilvy-digital-mkt', 'Phỏng vấn trình bày case study tối ưu chiến dịch quảng cáo.', 'scheduled', '2026-11-15 15:00:00', '2026-11-15 15:00:00'),
(11, 18, '2026-12-04 15:00:00', 'offline', 'Văn phòng Ogilvy, Quận 1, TP.HCM', NULL, 'Review portfolio thiết kế thương hiệu cùng Creative Director.', 'scheduled', '2026-11-15 16:00:00', '2026-11-15 16:00:00'),
(12, 19, '2026-11-22 10:00:00', 'offline', 'Hội sở Ngân hàng ACB, Quận 3, TP.HCM', NULL, 'Phỏng vấn hội đồng thẩm định tín dụng doanh nghiệp.', 'completed', '2026-11-15 11:30:00', '2026-11-22 12:00:00'),
(13, 20, '2026-12-05 09:30:00', 'online', NULL, 'https://meet.google.com/topcv-headhunter', 'Phỏng vấn kỹ năng khai thác và đánh giá ứng viên cấp cao.', 'scheduled', '2026-11-15 10:30:00', '2026-11-15 10:30:00'),
(14, 21, '2026-12-05 14:00:00', 'offline', 'Văn phòng Golden Gate, Cầu Giấy, Hà Nội', NULL, 'Phỏng vấn với Giám đốc Vận hành chuỗi nhà hàng.', 'scheduled', '2026-11-15 13:30:00', '2026-11-15 13:30:00'),
(15, 23, '2026-11-23 09:00:00', 'offline', 'Trụ sở Tập đoàn Lộc Trời, Long Xuyên, An Giang', NULL, 'Phỏng vấn chuyên môn kỹ thuật nông học và vùng nguyên liệu.', 'completed', '2026-11-15 12:00:00', '2026-11-23 11:00:00'),
(16, 24, '2026-12-06 10:00:00', 'online', NULL, 'https://meet.google.com/vng-fpa-interview', 'Bài test phân tích dữ liệu tài chính và phỏng vấn.', 'scheduled', '2026-11-15 09:30:00', '2026-11-15 09:30:00'),
(17, 25, '2026-12-06 14:30:00', 'online', NULL, 'https://meet.google.com/viettel-java-sr', 'Phỏng vấn kiến trúc Microservices và hệ thống chịu tải cao.', 'scheduled', '2026-11-15 10:00:00', '2026-11-15 10:00:00'),
(18, 26, '2026-11-24 14:00:00', 'offline', 'Văn phòng Deloitte, Quận 1, TP.HCM', NULL, 'Phỏng vấn vòng cuối với Audit Partner.', 'completed', '2026-11-15 13:00:00', '2026-11-24 16:00:00'),
(19, 27, '2026-12-07 09:30:00', 'offline', 'Văn phòng AA Corporation, Quận 1, TP.HCM', NULL, 'Trao đổi phương án thiết kế kiến trúc khách sạn.', 'scheduled', '2026-11-15 14:30:00', '2026-11-15 14:30:00'),
(20, 28, '2026-12-07 15:00:00', 'online', NULL, 'https://meet.google.com/ogilvy-content', 'Phỏng vấn sáng tạo nội dung video ngắn.', 'scheduled', '2026-11-15 15:30:00', '2026-11-15 15:30:00'),
(21, 29, '2026-11-25 10:00:00', 'phone', NULL, NULL, 'Phỏng vấn qua điện thoại về nghiệp vụ hải quan và logistics.', 'completed', '2026-11-15 14:00:00', '2026-11-25 11:00:00'),
(22, 30, '2026-12-08 09:00:00', 'offline', 'Văn phòng FPT Long Châu, Quận 10, TP.HCM', NULL, 'Kiểm tra kiến thức dược lý và tình huống tư vấn khách hàng.', 'scheduled', '2026-11-15 16:30:00', '2026-11-15 16:30:00'),
(23, 17, '2026-12-08 14:00:00', 'online', NULL, 'https://meet.google.com/thaco-cad-cam', 'Phỏng vấn kỹ thuật thiết kế cơ khí chế tạo.', 'scheduled', '2026-11-16 08:30:00', '2026-11-16 08:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `salary_min` decimal(15,2) DEFAULT NULL,
  `salary_max` decimal(15,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `employment_type` enum('full_time','part_time','contract','internship','remote') NOT NULL DEFAULT 'full_time',
  `deadline` date NOT NULL,
  `status` enum('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `description`, `requirements`, `benefits`, `salary_min`, `salary_max`, `location`, `experience`, `employment_type`, `deadline`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'PHP Backend Developer', 'Phát triển và bảo trì các hệ thống web backend bằng PHP.', 'Có kiến thức PHP, MySQL, REST API. Biết Laravel là lợi thế.', 'Môi trường trẻ, thưởng dự án, hỗ trợ học tập.', 15000000.00, 25000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-10-30', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(2, 1, 1, 'Junior Laravel Developer', 'Tham gia phát triển các sản phẩm web sử dụng Laravel.', 'Biết PHP, Laravel, MySQL và Git.', 'Đào tạo Laravel chuyên sâu, review code định kỳ.', 12000000.00, 18000000.00, 'Hà Nội', 'Dưới 1 năm', 'full_time', '2026-11-15', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(3, 2, 1, 'Frontend Developer', 'Phát triển giao diện web responsive và tối ưu trải nghiệm người dùng.', 'HTML, CSS, JavaScript. Biết React hoặc Vue là lợi thế.', 'Làm việc hybrid, phụ cấp ăn trưa.', 14000000.00, 22000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-10-20', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(4, 2, 1, 'Fullstack Developer', 'Phát triển các ứng dụng web từ frontend đến backend.', 'JavaScript, PHP, MySQL, REST API.', 'Thưởng hiệu suất, bảo hiểm đầy đủ.', 18000000.00, 30000000.00, 'Hà Nội', '2-3 năm', 'full_time', '2026-12-01', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(5, 3, 1, 'Backend PHP Developer', 'Xây dựng hệ thống backend cho sản phẩm tài chính.', 'PHP, Laravel, MySQL, Docker.', 'Mức lương cạnh tranh, bonus theo dự án.', 20000000.00, 35000000.00, 'TP. Hồ Chí Minh', '2-3 năm', 'full_time', '2026-11-30', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(6, 3, 3, 'Software Engineer', 'Phát triển các hệ thống xử lý dữ liệu cho nền tảng FinTech.', 'Java hoặc PHP, SQL, Git.', 'Thưởng cuối năm, bảo hiểm sức khỏe.', 18000000.00, 30000000.00, 'TP. Hồ Chí Minh', '1-3 năm', 'full_time', '2026-12-15', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(7, 4, 4, 'UI/UX Designer', 'Thiết kế giao diện và trải nghiệm người dùng cho sản phẩm web.', 'Figma, UI/UX Design, Design System.', 'Môi trường sáng tạo, hỗ trợ thiết bị.', 12000000.00, 20000000.00, 'TP. Hồ Chí Minh', '1-2 năm', 'full_time', '2026-10-25', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(8, 4, 1, 'Frontend Intern', 'Hỗ trợ team phát triển giao diện website.', 'HTML, CSS, JavaScript cơ bản.', 'Có mentor hướng dẫn trực tiếp.', 3000000.00, 6000000.00, 'TP. Hồ Chí Minh', 'Không yêu cầu', 'internship', '2026-10-10', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(9, 5, 1, 'PHP Developer', 'Phát triển nền tảng học trực tuyến.', 'PHP, MySQL, Laravel, Git.', 'Thời gian làm việc linh hoạt.', 13000000.00, 22000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-11-20', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(10, 5, 1, 'Junior Web Developer', 'Tham gia phát triển và bảo trì website giáo dục.', 'HTML, CSS, JavaScript, PHP.', 'Được đào tạo kỹ năng chuyên môn.', 10000000.00, 16000000.00, 'Hà Nội', 'Dưới 1 năm', 'full_time', '2026-12-10', 'approved', '2026-08-29 11:11:02', '2026-08-29 11:11:02'),
(11, 6, 2, 'Trưởng phòng Kinh doanh (Sales Manager)', 'Giỏi', 'Tốt nghiệp Đại học chuyên ngành Kinh tế, Quản trị kinh doanh, Thương mại hoặc các ngành liên quan.\r\nCó từ 2–3 năm kinh nghiệm trở lên ở vị trí Trưởng/Phó phòng hoặc quản lý đội nhóm sales (thường từ 5 nhân sự trở lên).\r\nKhả năng lập kế hoạch chiến lược, chịu áp lực doanh số tốt và kỹ năng đào tạo, dẫn dắt đội ngũ', 'Lương thường tết x3', 18000000.00, 30000000.00, 'Cầu Giấy, Hà Nội', 'Trưởng nhóm / Quản lý', 'full_time', '2026-11-17', 'approved', '2026-11-01 08:17:51', '2026-11-01 10:18:56'),
(12, 6, 20, 'Thực Tập Sinh Fullstack Developer', 'Tham gia phát triển tính năng mới cho ứng dụng web bằng ReactJS và các API bằng ASP.NET Core (.NET 9).\r\nViết và tối ưu truy vấn, stored procedure trên SQL Server; tham gia thiết kế bảng và chỉ mục cơ bản.\r\nViết API theo kiến trúc phân tầng (Clean Architecture), kết nối cơ sở dữ liệu bằng Dapper.\r\nTham gia sửa lỗi, kiểm thử chức năng và viết tài liệu kỹ thuật ngắn gọn.\r\nTìm hiểu và tham gia các bài toán tích hợp: cổng API (YARP), gửi thông báo đẩy, đồng bộ dữ liệu giữa các hệ thống.\r\nCó cơ hội tiếp cận thêm Flutter hoặc React Capacitor cho ứng dụng di động nếu phù hợp.', 'Đang là sinh viên năm 3 hoặc năm 4 ngành CNTT hoặc liên quan.\r\nNắm vững kiến thức lập trình hướng đối tượng và một ngôn ngữ backend (C# là lợi thế lớn).\r\nHiểu cơ bản về HTML, CSS, JavaScript và ít nhất một framework frontend (React được ưu tiên).\r\nBiết viết câu lệnh SQL cơ bản (SELECT, JOIN, GROUP BY, INSERT/UPDATE/DELETE).\r\nBiết sử dụng Git cơ bản (clone, commit, branch, pull request).\r\nCó tinh thần học hỏi, chủ động hỏi khi gặp khó khăn và tự đọc tài liệu.\r\nƯu tiên (không bắt buộc):\r\nĐã làm dự án cá nhân hoặc bài tập nhóm có frontend và backend hoàn chỉnh (đưa link GitHub).\r\nBiết về REST API, JWT hoặc xác thực cơ bản.\r\nBiết về SQL Server, Docker hoặc Linux cơ bản.\r\nCó kinh nghiệm dùng công cụ AI hỗ trợ lập trình là một điểm cộng.', NULL, 3000000.00, 5000000.00, 'Cầu Giấy, Hà Nội', 'Thực tập sinh', 'internship', '2026-12-01', 'approved', '2026-11-28 04:24:33', '2026-11-28 04:25:26'),
(13, 7, 20, 'Thực tập sinh Business Analyst', 'Hỗ trợ tiếp nhận và thu thập yêu cầu từ khách hàng, người sử dụng.\r\nHỗ trợ phân tích các nghiệp vụ, chi tiết hóa yêu cầu và mô hình hóa vào việc xây dựng các giải pháp phần mềm, chuyển thành tài liệu phân tích thiết kế đề xuất giải pháp và đàm phán với khách hàng.\r\nHỗ trợ đội QA/Tech trong việc kiểm thử tính phù hợp của ứng dụng (demo).\r\nTrao đổi với khách hàng để làm rõ thông tin, yêu cầu kinh doanh.\r\nĐánh giá các quy trình, dự đoán các yêu cầu, phát hiện các lĩnh vực cần cải tiến, phát triển và thực hiện các giải pháp.\r\nTham gia Dự án: học cách quản lý dự án, mỗi dự án sẽ có đặc thù triển khai khác nhau. Tham gia phát triển các ứng dụng phần mềm.\r\nBáo cáo: Viết báo cáo về các vấn đề gặp phải và gửi lên quản lý, người hướng dẫn trực tiếp.\r\nHỗ trợ xây dựng, mô hình hóa các dữ liệu thu nhận vào dự án cụ thể.', 'Sinh viên năm 3, năm cuối hoặc sinh viên mới ra trường của các khối ngành CNTT, Quản trị, Kinh tế hoặc các chuyên ngành liên quan.\r\nCó kiến thức cơ bản về B data, AI, Data warehouse.\r\nBiết cơ bản về PowerBI hay về lập trình như Python, SQL... là một lợi thế.\r\nBiết sử dụng các công cụ phục vụ cho công việc như figma, drawio hoặc Microsoft Visio.\r\nƯu tiên biết về Social Listening và Data Labeling, thành thạo bộ Microsoft Office.\r\nCó khả năng đọc hiểu và làm việc với các tài liệu Tiếng Anh.\r\nCó laptop cá nhân để chủ động trong công việc.\r\nMôi trường nghiêm khắc, kỷ luật, áp lực cao, yêu cầu sự chủ động và tinh thần trách nhiệm.\r\nĐề cao chất lượng sản phẩm, cam kết đến cùng với công việc.', 'Được trải nghiệm môi trường làm việc trong các lĩnh vực hot của ngành CNTT như AI, Big Data, Digital Transformation.\r\nLàm việc với hệ thống dữ liệu lớn với nhiều lĩnh vực khác nhau, tham gia các chương trình đào tạo trước khi bắt đầu công việc và trong quá trình làm việc theo yêu cầu công việc.\r\nTrực tiếp tham gia vào các dự án B2B của MH Solution.\r\nCó cơ hội làm việc và học hỏi với những người có chuyên môn sâu về phân tích dữ liệu (Data Analyst), hoặc phân tích kinh doanh Business Analyst, Business Analytics, Trí tuệ nhân tạo (AI), Học máy (Machine Learning), ...\r\nThời gian làm việc linh hoạt phù hợp với lịch học của sinh viên.\r\nNhận bảng xác nhận quá trình thực tập, xác nhận kinh nghiệm làm việc từ Công ty, từ đó tạo các điều kiện thuận lợi cho công việc trong tương lai.\r\nĐược cung cấp đồ ngủ trưa nhân viên (thảm, gối, chăn).\r\nCó nhiều cơ hội thăng thăng tiến lên vị trí cao hơn.', 1000000.00, 1000000.00, 'Cầu Giấy, Hà Nội', 'Thực tập sinh', 'internship', '2026-12-26', 'approved', '2026-11-29 02:53:30', '2026-11-29 02:54:15'),
(14, 8, 21, 'Bác sĩ Đa khoa Khám bệnh', 'Thực hiện thăm khám, chẩn đoán và tư vấn phác đồ điều trị nội khoa cho bệnh nhân tại bệnh viện.', 'Tốt nghiệp Bác sĩ Đa khoa, có chứng chỉ hành nghề khám chữa bệnh từ 2 năm trở lên.', 'Thu nhập hấp dẫn theo năng lực chuyên môn, bảo hiểm sức khỏe toàn diện cho gia đình.', 30000000.00, 50000000.00, 'Hà Nội', '2-5 năm', 'full_time', '2026-12-30', 'approved', '2026-11-03 08:00:00', '2026-11-03 08:30:00'),
(15, 8, 21, 'Điều dưỡng viên Chăm sóc Nội khoa', 'Thực hiện y lệnh của bác sĩ, chăm sóc người bệnh và hỗ trợ quy trình khám chữa bệnh.', 'Tốt nghiệp Cao đẳng/Đại học Điều dưỡng, có chứng chỉ hành nghề, tận tâm với bệnh nhân.', 'Phụ cấp trực ca, thưởng lễ tết, chế độ nghỉ mát hàng năm.', 10000000.00, 15000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-12-28', 'approved', '2026-11-03 08:15:00', '2026-11-03 08:35:00'),
(16, 23, 21, 'Dược sĩ Tư vấn Bán thuốc', 'Tư vấn sử dụng thuốc an toàn, hợp lý theo đơn bác sĩ và chăm sóc khách hàng tại nhà thuốc.', 'Tốt nghiệp Trung cấp/Cao đẳng/Đại học Dược, giao tiếp nhẹ nhàng, trung thực.', 'Lương cứng + thưởng doanh số cửa hàng, đào tạo chuyên môn định kỳ.', 9000000.00, 14000000.00, 'TP. Hồ Chí Minh', 'Dưới 1 năm', 'full_time', '2026-12-25', 'approved', '2026-11-03 08:40:00', '2026-11-03 09:00:00'),
(17, 9, 18, 'Giáo viên Luyện thi IELTS (7.5+)', 'Giảng dạy các lớp IELTS từ cơ bản đến nâng cao, theo dõi tiến độ và chấm chữa bài cho học viên.', 'Có chứng chỉ IELTS 7.5 trở lên (không kỹ năng nào dưới 7.0), kỹ năng sư phạm truyền cảm hứng.', 'Thu nhập cạnh tranh theo giờ dạy, thưởng thành tích học viên đạt band.', 20000000.00, 35000000.00, 'Hà Nội', '1-3 năm', 'full_time', '2026-12-29', 'approved', '2026-11-03 09:10:00', '2026-11-03 09:30:00'),
(18, 9, 22, 'Chuyên viên Tư vấn Tuyển sinh & Đào tạo', 'Tư vấn lộ trình học tiếng Anh phù hợp cho học sinh, sinh viên và người đi làm.', 'Tốt nghiệp Cao đẳng/Đại học, giọng nói chuẩn, yêu thích lĩnh vực giáo dục.', 'Lương cứng + hoa hồng tuyển sinh + thưởng nóng tuần/tháng.', 10000000.00, 20000000.00, 'Đà Nẵng', 'Dưới 1 năm', 'full_time', '2026-12-22', 'approved', '2026-11-03 09:40:00', '2026-11-03 10:00:00'),
(19, 10, 14, 'Chuyên viên Quan hệ Khách hàng Doanh nghiệp (Tín dụng)', 'Tìm kiếm, thẩm định hồ sơ vay vốn và cung cấp giải pháp tài chính cho khách hàng doanh nghiệp.', 'Tốt nghiệp Đại học chuyên ngành Tài chính, Ngân hàng, Kinh tế; kỹ năng đàm phán tốt.', 'Thưởng kinh doanh theo quý, chế độ vay ưu đãi dành cho cán bộ nhân viên.', 15000000.00, 28000000.00, 'TP. Hồ Chí Minh', '1-3 năm', 'full_time', '2026-12-30', 'approved', '2026-11-04 08:00:00', '2026-11-04 08:20:00'),
(20, 10, 15, 'Giao dịch viên Ngân hàng', 'Thực hiện các giao dịch tiền gửi, thanh toán, chuyển tiền và tư vấn sản phẩm thẻ tại quầy.', 'Ngoại hình ưa nhìn, cẩn thận, tốt nghiệp chuyên ngành Tài chính – Ngân hàng hoặc Kế toán.', 'Phụ cấp trang điểm, đồng phục, thưởng cuối năm hấp dẫn.', 11000000.00, 16000000.00, 'Hà Nội', 'Không yêu cầu', 'full_time', '2026-12-24', 'approved', '2026-11-04 08:30:00', '2026-11-04 08:50:00'),
(21, 11, 13, 'Trợ lý Kiểm toán Báo cáo Tài chính', 'Tham gia kiểm toán báo cáo tài chính cho các tập đoàn đa quốc gia và doanh nghiệp niêm yết.', 'Tốt nghiệp chuyên ngành Kiểm toán, Kế toán, Tài chính; ưu tiên đang theo học ACCA/CPA.', 'Đào tạo chuẩn quốc tế, phụ cấp công tác phí, cơ hội thăng tiến rõ ràng.', 14000000.00, 22000000.00, 'TP. Hồ Chí Minh', 'Dưới 1 năm', 'full_time', '2026-12-31', 'approved', '2026-11-04 09:00:00', '2026-11-04 09:20:00'),
(22, 11, 23, 'Chuyên viên Tư vấn Tài chính Doanh nghiệp (M&A)', 'Phân tích định giá doanh nghiệp, lập mô hình tài chính và tư vấn thương vụ mua bán sáp nhập.', 'Có từ 2 năm kinh nghiệm phân tích tài chính hoặc đầu tư, thành thạo Excel và tiếng Anh.', 'Mức lương cạnh tranh, thưởng theo dự án tư vấn thành công.', 25000000.00, 42000000.00, 'Hà Nội', '2-4 năm', 'full_time', '2027-01-05', 'approved', '2026-11-04 09:30:00', '2026-11-04 09:50:00'),
(23, 20, 12, 'Kế toán Tổng hợp & Thuế', 'Hạch toán nghiệp vụ phát sinh, lập báo cáo tài chính, kê khai và quyết toán thuế định kỳ.', 'Tốt nghiệp Đại học chuyên ngành Kế toán, có ít nhất 2 năm kinh nghiệm kế toán tổng hợp, thạo MISA.', 'Lương tháng 13, thưởng hiệu suất quý, bảo hiểm sức khỏe.', 15000000.00, 22000000.00, 'Hà Nội', '2-3 năm', 'full_time', '2026-12-27', 'approved', '2026-11-05 08:00:00', '2026-11-05 08:20:00'),
(24, 12, 25, 'Luật sư Tư vấn Doanh nghiệp & Đầu tư', 'Tư vấn pháp lý về đầu tư nước ngoài, M&A, sở hữu trí tuệ và giải quyết tranh chấp thương mại.', 'Có thẻ Luật sư, tiếng Anh pháp lý thành thạo, tối thiểu 3 năm kinh nghiệm tại công ty luật.', 'Chế độ đãi ngộ chuẩn quốc tế, thưởng theo hiệu quả vụ việc.', 30000000.00, 50000000.00, 'TP. Hồ Chí Minh', '3-5 năm', 'full_time', '2027-01-10', 'approved', '2026-11-05 08:30:00', '2026-11-05 08:50:00'),
(25, 12, 25, 'Chuyên viên Pháp chế Hợp đồng', 'Soạn thảo, rà soát hợp đồng thương mại và đảm bảo tuân thủ pháp luật trong hoạt động doanh nghiệp.', 'Tốt nghiệp Cử nhân Luật, có từ 1 năm kinh nghiệm pháp chế nội bộ.', 'Làm việc 5 ngày/tuần, môi trường chuyên nghiệp, hỗ trợ đào tạo nghiệp vụ.', 14000000.00, 20000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-12-26', 'approved', '2026-11-05 09:00:00', '2026-11-05 09:20:00'),
(26, 13, 27, 'Kỹ sư Giám sát Thi công Xây dựng', 'Giám sát tiến độ, chất lượng và an toàn lao động tại công trường dự án cao tầng.', 'Tốt nghiệp Đại học chuyên ngành Xây dựng Dân dụng & Công nghiệp, biết đọc bản vẽ AutoCAD.', 'Phụ cấp công trường, thưởng tiến độ dự án, BHXH đầy đủ.', 18000000.00, 28000000.00, 'TP. Hồ Chí Minh', '2-4 năm', 'full_time', '2026-12-29', 'approved', '2026-11-05 09:30:00', '2026-11-05 09:50:00'),
(27, 22, 27, 'Kiến trúc sư Chủ trì Thiết kế', 'Lên ý tưởng phương án kiến trúc, triển khai bản vẽ kỹ thuật thi công cho các dự án khách sạn, nghỉ dưỡng.', 'Tốt nghiệp Đại học Kiến trúc, thành thạo AutoCAD, Revit, SketchUp.', 'Thưởng theo dự án thiết kế, môi trường sáng tạo đẳng cấp quốc tế.', 22000000.00, 36000000.00, 'Hà Nội', '3-5 năm', 'full_time', '2026-12-30', 'approved', '2026-11-06 08:00:00', '2026-11-06 08:20:00'),
(28, 22, 4, 'Chuyên viên Thiết kế Nội thất 3D', 'Thiết kế phối cảnh 3D không gian nội thất, lựa chọn vật liệu và triển khai hồ sơ kỹ thuật.', 'Thành thạo 3ds Max, Corona/V-Ray, AutoCAD và Photoshop; gu thẩm mỹ tinh tế.', 'Lương tháng 13, du lịch nghỉ dưỡng hàng năm.', 15000000.00, 24000000.00, 'TP. Hồ Chí Minh', '1-3 năm', 'full_time', '2026-12-23', 'approved', '2026-11-06 08:30:00', '2026-11-06 08:50:00'),
(29, 14, 26, 'Kỹ sư Thiết kế Cơ khí Chế tạo (CAD/CAM)', 'Thiết kế chi tiết máy, khuôn mẫu và lập quy trình gia công cơ khí chính xác.', 'Tốt nghiệp Đại học chuyên ngành Cơ khí chế tạo, thành thạo SolidWorks và AutoCAD.', 'Có xe đưa đón nhân viên, hỗ trợ nhà ở và phụ cấp ăn ca.', 16000000.00, 25000000.00, 'Đà Nẵng', '1-3 năm', 'full_time', '2026-12-28', 'approved', '2026-11-06 09:00:00', '2026-11-06 09:20:00'),
(30, 14, 34, 'Kỹ sư Quản lý Chất lượng Sản xuất (QA/QC)', 'Kiểm soát chất lượng linh kiện cơ khí, xây dựng tiêu chuẩn ISO và cải tiến quy trình sản xuất.', 'Tốt nghiệp kỹ thuật công nghiệp/cơ khí, am hiểu tiêu chuẩn ISO 9001, IATF 16949.', 'Thưởng năng suất hàng tháng, chế độ phúc lợi toàn diện.', 14000000.00, 21000000.00, 'Đà Nẵng', '1-2 năm', 'full_time', '2026-12-21', 'approved', '2026-11-06 09:30:00', '2026-11-06 09:50:00'),
(31, 15, 28, 'Quản lý Tiền sảnh Khách sạn (Front Office Manager)', 'Điều hành bộ phận Lễ tân, Concierge và đảm bảo tiêu chuẩn trải nghiệm khách lưu trú 5 sao.', 'Tốt nghiệp chuyên ngành Quản trị Khách sạn, tiếng Anh giao tiếp lưu loát, 3 năm kinh nghiệm.', 'Phí phục vụ (Service Charge) hàng tháng, bao ăn ca và đồng phục.', 18000000.00, 26000000.00, 'Đà Nẵng', '3-5 năm', 'full_time', '2026-12-27', 'approved', '2026-11-07 08:00:00', '2026-11-07 08:20:00'),
(32, 24, 28, 'Chuyên viên Điều hành Tour Du lịch Quốc tế', 'Thiết kế chương trình tour, đặt dịch vụ vé máy bay, khách sạn và điều phối hướng dẫn viên.', 'Tốt nghiệp chuyên ngành Du lịch, kỹ năng tổ chức và xử lý tình huống linh hoạt.', 'Thưởng theo đoàn khách, cơ hội đi khảo sát tuyến điểm nước ngoài.', 12000000.00, 18000000.00, 'TP. Hồ Chí Minh', '1-2 năm', 'full_time', '2026-12-24', 'approved', '2026-11-07 08:30:00', '2026-11-07 08:50:00'),
(33, 16, 29, 'Quản lý Chuỗi Nhà hàng', 'Quản lý doanh thu, chi phí nguyên vật liệu, chất lượng phục vụ và đào tạo nhân sự tại nhà hàng.', 'Có ít nhất 2 năm kinh nghiệm quản lý trong ngành F&B, chịu được áp lực cao.', 'Thưởng KPI doanh thu hàng tháng, lương tháng 13, bảo hiểm sức khỏe.', 16000000.00, 24000000.00, 'Hà Nội', '2-4 năm', 'full_time', '2026-12-26', 'approved', '2026-11-07 09:00:00', '2026-11-07 09:20:00'),
(34, 16, 29, 'Bếp trưởng Điều hành (Executive Chef)', 'Xây dựng thực đơn mới, kiểm soát định lượng món ăn và đảm bảo vệ sinh an toàn thực phẩm.', 'Tối thiểu 4 năm kinh nghiệm bếp trưởng nhà hàng Âu/Á, sáng tạo và quản lý đội nhóm tốt.', 'Gói thu nhập hấp dẫn, thưởng lợi nhuận quý.', 22000000.00, 35000000.00, 'TP. Hồ Chí Minh', '3-5 năm', 'full_time', '2026-12-30', 'approved', '2026-11-07 09:30:00', '2026-11-07 09:50:00'),
(35, 17, 30, 'Kỹ sư Nông nghiệp & Bảo vệ Thực vật', 'Hướng dẫn nông dân kỹ thuật canh tác bền vững, phòng trừ sâu bệnh và giám sát vùng nguyên liệu.', 'Tốt nghiệp Đại học Nông lâm/Nông nghiệp chuyên ngành Trồng trọt hoặc Bảo vệ thực vật.', 'Phụ cấp công tác địa bàn, thưởng mùa vụ, đào tạo chuyên sâu.', 12000000.00, 18000000.00, 'Cần Thơ', '1-2 năm', 'full_time', '2026-12-29', 'approved', '2026-11-08 08:00:00', '2026-11-08 08:20:00'),
(36, 25, 30, 'Chuyên viên Quản lý Trang trại Chăn nuôi Công nghệ cao', 'Quản lý quy trình dinh dưỡng, thú y và vận hành hệ thống trang trại bò sữa chuẩn GlobalG.A.P.', 'Tốt nghiệp chuyên ngành Chăn nuôi – Thú y, có kinh nghiệm quản lý trang trại quy mô lớn.', 'Hỗ trợ chỗ ở tại trang trại, thưởng hiệu suất sản lượng sữa.', 16000000.00, 25000000.00, 'TP. Hồ Chí Minh', '2-3 năm', 'full_time', '2026-12-28', 'approved', '2026-11-08 08:30:00', '2026-11-08 08:50:00'),
(37, 18, 24, 'Account Executive (Truyền thông & Sự kiện)', 'Làm việc trực tiếp với nhãn hàng, lập đề xuất chiến dịch truyền thông và điều phối sản xuất.', 'Tốt nghiệp ngành Marketing/Truyền thông, giao tiếp tiếng Anh tốt, quản lý đa nhiệm.', 'Môi trường agency sáng tạo hàng đầu, thưởng dự án cuối năm.', 14000000.00, 22000000.00, 'TP. Hồ Chí Minh', '1-2 năm', 'full_time', '2026-12-25', 'approved', '2026-11-08 09:00:00', '2026-11-08 09:20:00'),
(38, 18, 2, 'Performance Digital Marketing Specialist', 'Triển khai và tối ưu ngân sách quảng cáo Google Ads, Meta Ads, TikTok Ads cho các nhãn hàng lớn.', 'Có ít nhất 1 năm kinh nghiệm chạy quảng cáo chuyển đổi, phân tích dữ liệu GA4 tốt.', 'Thưởng theo hiệu quả chiến dịch, ngân sách học tập chuyên môn.', 15000000.00, 24000000.00, 'Hà Nội', '1-3 năm', 'full_time', '2026-12-27', 'approved', '2026-11-08 09:30:00', '2026-11-08 09:50:00'),
(39, 18, 9, 'Creative Content Creator (TikTok / YouTube)', 'Lên kịch bản, quay dựng và dẫn dắt nội dung video ngắn sáng tạo cho các chiến dịch thương hiệu.', 'Có tư duy hình ảnh tốt, sử dụng thành thạo CapCut/Premiere, bắt kịp xu hướng.', 'Trang bị đầy đủ thiết bị quay dựng, thưởng viral video.', 12000000.00, 18000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-12-22', 'approved', '2026-11-09 08:00:00', '2026-11-09 08:20:00'),
(40, 18, 10, 'Senior Graphic Designer (Branding)', 'Thiết kế bộ nhận diện thương hiệu, bao bì sản phẩm và key visual cho các chiến dịch quảng cáo.', 'Thành thạo Illustrator, Photoshop, InDesign; có portfolio ấn tượng.', 'Cấp MacBook, môi trường cởi mở, du lịch hàng năm.', 16000000.00, 25000000.00, 'TP. Hồ Chí Minh', '2-4 năm', 'full_time', '2026-12-26', 'approved', '2026-11-09 08:30:00', '2026-11-09 08:50:00'),
(41, 18, 11, 'Social Media & Community Manager', 'Xây dựng kế hoạch nội dung Fanpage, quản trị cộng đồng và xử lý khủng hoảng truyền thông mạng xã hội.', 'Có kinh nghiệm quản trị kênh social từ 1 năm, khả năng viết lách linh hoạt.', 'Lương tháng 13, thưởng hiệu suất tăng trưởng kênh.', 12000000.00, 17000000.00, 'TP. Hồ Chí Minh', '1-2 năm', 'full_time', '2026-12-20', 'approved', '2026-11-09 09:00:00', '2026-11-09 09:20:00'),
(42, 18, 35, 'Biên tập viên Nội dung Truyền hình & Số', 'Biên tập kịch bản chương trình, viết bài PR báo chí và sản xuất phóng sự thương hiệu.', 'Tốt nghiệp Báo chí – Truyền thông, khả năng viết sắc bén và tư duy biên tập tốt.', 'Nhuận bút hấp dẫn, chế độ bảo hiểm đầy đủ.', 13000000.00, 19000000.00, 'Hà Nội', '1-3 năm', 'full_time', '2026-12-24', 'approved', '2026-11-09 09:30:00', '2026-11-09 09:50:00'),
(43, 21, 16, 'Chuyên viên Tuyển dụng Nhân sự Cấp cao (Headhunter)', 'Tìm kiếm, đánh giá và kết nối ứng viên quản lý cấp trung và cấp cao cho doanh nghiệp đối tác.', 'Có từ 1 năm kinh nghiệm tuyển dụng, kỹ năng phỏng vấn và mở rộng mạng lưới ứng viên.', 'Lương cứng + hoa hồng tuyển dụng không giới hạn.', 14000000.00, 30000000.00, 'Hà Nội', '1-2 năm', 'full_time', '2026-12-28', 'approved', '2026-11-10 08:00:00', '2026-11-10 08:20:00'),
(44, 26, 5, 'Chuyên viên C&B (Lương thưởng & Phúc lợi)', 'Tính lương hàng tháng, quản lý BHXH, thuế TNCN và xây dựng chính sách đãi ngộ nhân viên.', 'Am hiểu Luật Lao động, thành thạo Excel nâng cao, cẩn thận và bảo mật thông tin.', 'Làm việc 5 ngày/tuần, gói bảo hiểm sức khỏe cao cấp.', 14000000.00, 20000000.00, 'TP. Hồ Chí Minh', '1-3 năm', 'full_time', '2026-12-25', 'approved', '2026-11-10 08:30:00', '2026-11-10 08:50:00'),
(45, 26, 17, 'Chuyên viên Hành chính Văn phòng & Lễ tân', 'Quản lý văn phòng phẩm, đặt vé công tác, đón tiếp khách hàng và hỗ trợ tổ chức sự kiện nội bộ.', 'Tốt nghiệp Cao đẳng/Đại học, nhanh nhẹn, giao tiếp lịch thiệp, thành thạo tin học văn phòng.', 'Phụ cấp ăn trưa, gửi xe, thưởng lễ tết đầy đủ.', 9000000.00, 13000000.00, 'Hà Nội', 'Dưới 1 năm', 'full_time', '2026-12-19', 'approved', '2026-11-10 09:00:00', '2026-11-10 09:20:00'),
(46, 19, 20, 'Senior Java Microservices Developer', 'Phát triển kiến trúc backend phân tán chịu tải cao cho các hệ thống viễn thông và chính phủ số.', 'Tối thiểu 3 năm kinh nghiệm Java Spring Boot, PostgreSQL, Redis, Docker.', 'Lương tháng 13, thưởng dự án quý, bảo hiểm sức khỏe toàn diện.', 28000000.00, 45000000.00, 'Hà Nội', '3-5 năm', 'full_time', '2026-12-31', 'approved', '2026-11-10 09:30:00', '2026-11-10 09:50:00'),
(47, 20, 1, 'Lập trình viên .NET C# (ASP.NET Core)', 'Phát triển tính năng mới cho nền tảng quản trị doanh nghiệp hợp nhất MISA AMIS.', 'Nắm vững C#, ASP.NET Core, SQL Server, REST API và kiến trúc phân tầng.', 'Thưởng dự án, đào tạo nội bộ bài bản, teambuilding hàng năm.', 18000000.00, 32000000.00, 'Hà Nội', '1-3 năm', 'full_time', '2026-12-30', 'approved', '2026-11-11 08:00:00', '2026-11-11 08:20:00'),
(48, 27, 7, 'Data Engineer (Big Data & Pipeline)', 'Xây dựng và tối ưu luồng dữ liệu ETL phục vụ hệ thống phân tích và gợi ý sản phẩm số.', 'Thành thạo Python, SQL, Spark/Airflow và cơ sở dữ liệu phân tán.', 'MacBook Pro làm việc, bảo hiểm sức khỏe cao cấp, pantry miễn phí.', 26000000.00, 42000000.00, 'TP. Hồ Chí Minh', '2-4 năm', 'full_time', '2027-01-08', 'approved', '2026-11-11 08:30:00', '2026-11-11 08:50:00'),
(49, 27, 3, 'Chuyên viên Phân tích Tài chính & Đầu tư (FP&A)', 'Lập ngân sách, dự báo dòng tiền và phân tích hiệu quả đầu tư cho các đơn vị thành viên.', 'Tốt nghiệp Tài chính – Kế toán, có kinh nghiệm FP&A, thành thạo Excel và Power BI.', 'Thưởng hiệu suất cuối năm, chế độ phúc lợi cạnh tranh.', 22000000.00, 35000000.00, 'TP. Hồ Chí Minh', '2-4 năm', 'full_time', '2026-12-29', 'approved', '2026-11-11 09:00:00', '2026-11-11 09:20:00'),
(50, 25, 31, 'Chuyên viên Xuất nhập khẩu & Logistics', 'Thực hiện thủ tục hải quan, làm việc với hãng tàu và điều phối vận chuyển nguyên vật liệu nhập khẩu.', 'Tốt nghiệp Ngoại thương/Logistics, tiếng Anh giao tiếp tốt, nắm vững Incoterms.', 'Thưởng quý, đầy đủ BHXH, chế độ nghỉ mát hàng năm.', 14000000.00, 21000000.00, 'Hải Phòng', '1-3 năm', 'full_time', '2026-12-27', 'approved', '2026-11-11 09:30:00', '2026-11-11 09:50:00'),
(51, 23, 32, 'Chuyên viên Chăm sóc Khách hàng & Trải nghiệm', 'Tiếp nhận phản hồi, tư vấn đơn hàng dược phẩm trực tuyến và nâng cao mức độ hài lòng khách hàng.', 'Giọng nói dễ nghe, kiên nhẫn, kỹ năng giao tiếp và xử lý khiếu nại tốt.', 'Lương cứng + thưởng chất lượng dịch vụ, làm việc trong môi trường chuyên nghiệp.', 9500000.00, 14000000.00, 'TP. Hồ Chí Minh', 'Không yêu cầu', 'full_time', '2026-12-21', 'approved', '2026-11-12 08:00:00', '2026-11-12 08:20:00'),
(52, 13, 33, 'Chuyên viên Phát triển Dự án Bất động sản', 'Nghiên cứu thị trường, thẩm định quỹ đất và thực hiện thủ tục pháp lý đầu tư dự án mới.', 'Tốt nghiệp Kinh tế, Xây dựng hoặc Luật; có từ 2 năm kinh nghiệm phát triển dự án BĐS.', 'Lương cạnh tranh + thưởng theo tiến độ pháp lý dự án.', 20000000.00, 32000000.00, 'TP. Hồ Chí Minh', '2-4 năm', 'full_time', '2026-12-30', 'approved', '2026-11-12 08:30:00', '2026-11-12 08:50:00'),
(53, 15, 28, 'Lễ tân Khách sạn 5 sao', 'Thực hiện thủ tục check-in, check-out, tư vấn dịch vụ lưu trú và hỗ trợ khách quốc tế.', 'Tốt nghiệp chuyên ngành Du lịch/Khách sạn hoặc Ngoại ngữ, tiếng Anh giao tiếp tốt.', 'Lương + phí dịch vụ + ăn ca, cơ hội thăng tiến lên giám sát tiền sảnh.', 9000000.00, 13000000.00, 'Hà Nội', 'Không yêu cầu', 'full_time', '2026-12-23', 'approved', '2026-11-12 09:00:00', '2026-11-12 09:20:00'),
(54, 9, 22, 'Trợ giảng Tiếng Anh (Part-time)', 'Hỗ trợ giáo viên trên lớp, kèm cặp bài tập về nhà và tổ chức câu lạc bộ giao tiếp cho học viên.', 'Sinh viên năm 2-4 chuyên ngành Ngôn ngữ Anh hoặc có IELTS từ 6.5 trở lên.', 'Lịch làm việc linh hoạt theo ca học, được đào tạo kỹ năng trợ giảng.', 3500000.00, 6000000.00, 'Hà Nội', 'Không yêu cầu', 'part_time', '2026-12-18', 'approved', '2026-11-12 09:30:00', '2026-11-12 09:50:00'),
(55, 17, 30, 'Nhân viên Kinh doanh Vật tư Nông nghiệp', 'Phát triển hệ thống đại lý phân bón, thuốc bảo vệ thực vật và hỗ trợ kỹ thuật cho nhà nông.', 'Yêu thích công việc thị trường, ưu tiên tốt nghiệp ngành Nông học hoặc Kinh tế nông nghiệp.', 'Lương cứng + phụ cấp đi lại + hoa hồng doanh số.', 11000000.00, 20000000.00, 'Cần Thơ', 'Dưới 1 năm', 'full_time', '2026-12-26', 'approved', '2026-11-13 08:00:00', '2026-11-13 08:20:00'),
(56, 12, 25, 'Thực tập sinh Pháp lý (Legal Intern)', 'Hỗ trợ luật sư nghiên cứu văn bản pháp luật, dịch thuật tài liệu pháp lý và chuẩn bị hồ sơ.', 'Sinh viên năm cuối Đại học Luật, đọc hiểu tiếng Anh pháp lý tốt, cẩn thận.', 'Trợ cấp thực tập hàng tháng, được hướng dẫn trực tiếp bởi luật sư thành viên.', 4000000.00, 6000000.00, 'TP. Hồ Chí Minh', 'Không yêu cầu', 'internship', '2026-12-16', 'approved', '2026-11-13 08:30:00', '2026-11-13 08:50:00'),
(57, 11, 13, 'Thực tập sinh Kiểm toán (Audit Intern)', 'Tham gia cùng nhóm kiểm toán kiểm tra chứng từ, đối chiếu số liệu và lập giấy tờ làm việc.', 'Sinh viên năm cuối chuyên ngành Kiểm toán, Kế toán, Tài chính; thành thạo Excel.', 'Trợ cấp thực tập + công tác phí, cơ hội trở thành trợ lý kiểm toán chính thức.', 5000000.00, 7000000.00, 'Hà Nội', 'Không yêu cầu', 'internship', '2026-12-15', 'approved', '2026-11-13 09:00:00', '2026-11-13 09:20:00'),
(58, 27, 20, 'Frontend React / TypeScript Developer', 'Xây dựng giao diện web hiệu năng cao và trải nghiệm tương tác mượt mà cho sản phẩm số.', 'Thành thạo React, TypeScript, HTML/CSS, REST API và tối ưu hiệu năng trình duyệt.', 'Làm việc hybrid linh hoạt, bảo hiểm sức khỏe PVI, thưởng cuối năm.', 22000000.00, 36000000.00, 'TP. Hồ Chí Minh', '2-3 năm', 'full_time', '2027-01-05', 'approved', '2026-11-13 09:30:00', '2026-11-13 09:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_categories`
--

CREATE TABLE `job_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_categories`
--

INSERT INTO `job_categories` (`id`, `name`, `description`, `created_at`, `updated_at`, `icon`) VALUES
(1, 'Information Technology', 'Công nghệ thông tin và phát triển phần mềm', '2026-08-29 11:10:34', '2026-08-29 11:10:34', NULL),
(2, 'Marketing', 'Marketing và Digital Marketing', '2026-08-29 11:10:34', '2026-08-29 11:10:34', NULL),
(3, 'Finance', 'Tài chính và kế toán', '2026-08-29 11:10:34', '2026-08-29 11:10:34', NULL),
(4, 'Design', 'Thiết kế UI/UX và thiết kế đồ họa', '2026-08-29 11:10:34', '2026-08-29 11:10:34', NULL),
(5, 'Human Resources', 'Nhân sự và tuyển dụng', '2026-08-29 11:10:34', '2026-08-29 11:10:34', NULL),
(7, 'Kỹ sư dữ liệu', NULL, '2026-11-01 17:31:40', '2026-11-01 17:31:40', NULL),
(9, 'Content Creator', NULL, '2026-11-01 17:32:16', '2026-11-01 17:32:16', NULL),
(10, 'Thiết kế đồ họa', NULL, '2026-11-01 17:32:28', '2026-11-01 17:32:28', NULL),
(11, 'Quản trị mạng xã hội', NULL, '2026-11-01 17:32:40', '2026-11-01 17:32:40', NULL),
(12, 'Kế toán tổng hợp', NULL, '2026-11-01 17:32:52', '2026-11-01 17:32:52', NULL),
(13, 'Kiểm toán', NULL, '2026-11-01 17:33:02', '2026-11-01 17:33:02', NULL),
(14, 'Chuyên viên tín dụng', NULL, '2026-11-01 17:33:13', '2026-11-01 17:33:13', NULL),
(15, 'Giao dịch viên ngân hàng', NULL, '2026-11-01 17:33:24', '2026-11-01 17:33:24', NULL),
(16, 'Chuyên viên tuyển dụng', NULL, '2026-11-01 17:33:48', '2026-11-01 17:33:48', NULL),
(17, 'Hành chính văn phòng', NULL, '2026-11-01 17:33:59', '2026-11-01 17:33:59', NULL),
(18, 'Giáo viên tiếng Anh', NULL, '2026-11-01 17:34:10', '2026-11-01 17:34:10', NULL),
(20, 'Công nghệ thông tin', NULL, '2026-11-28 04:22:31', '2026-11-28 04:22:31', NULL),
(21, 'Y tế – Chăm sóc sức khỏe', NULL, '2026-11-28 04:56:33', '2026-11-28 04:56:33', NULL),
(22, 'Giáo dục – Đào tạo', 'Giáo viên, giảng viên, gia sư', '2026-11-28 04:57:33', '2026-11-28 04:57:33', NULL),
(23, 'Kinh tế – Tài chính', 'Chuyên viên tài chính, kế toán, kiểm toán', '2026-11-28 04:57:55', '2026-11-28 04:57:55', NULL),
(24, 'Marketing – Truyền thông', 'Chuyên viên marketing, PR, quảng cáo', '2026-11-28 04:58:13', '2026-11-28 04:58:13', NULL),
(25, 'Luật- Pháp lý', 'Luật sư, công chứng viên, thẩm phán', '2026-11-28 04:58:33', '2026-11-28 04:58:33', NULL),
(26, 'Kỹ thuật – Cơ khí', 'Kỹ sư cơ khí, kỹ thuật viên', '2026-11-28 04:59:55', '2026-11-28 04:59:55', NULL),
(27, 'Kiến trúc – Xây dựng', 'Kiến trúc sư, kỹ sư xây dựng', '2026-11-28 05:00:09', '2026-11-28 05:00:09', NULL),
(28, 'Du lịch – Khách sạn', 'Hướng dẫn viên, quản lý khách sạn', '2026-11-28 05:00:32', '2026-11-28 05:00:32', NULL),
(29, 'Nhà hàng – Ẩm thực', 'Đầu bếp, chuyên gia pha chế, quản lý nhà hàng', '2026-11-28 05:00:52', '2026-11-28 05:00:52', NULL),
(30, 'Nông nghiệp – Lâm nghiệp', 'Kỹ sư nông nghiệp, chủ trang trại', '2026-11-28 05:01:18', '2026-11-28 05:01:18', NULL),
(31, 'Logistics – Xuất nhập khẩu', 'Khai báo hải quan, điều phối kho vận, chuỗi cung ứng', '2026-11-02 11:40:00', '2026-11-02 11:40:00', 'fa-truck'),
(32, 'Bán lẻ – Chăm sóc khách hàng', 'Tư vấn bán hàng, chăm sóc khách hàng, quản lý cửa hàng', '2026-11-02 11:40:00', '2026-11-02 11:40:00', 'fa-headset'),
(33, 'Bất động sản', 'Phát triển dự án, thẩm định giá, kinh doanh bất động sản', '2026-11-02 11:40:00', '2026-11-02 11:40:00', 'fa-building'),
(34, 'Sản xuất – Vận hành', 'Quản lý chất lượng QA/QC, vận hành dây chuyền nhà máy', '2026-11-02 11:40:00', '2026-11-02 11:40:00', 'fa-industry'),
(35, 'Báo chí – Truyền hình', 'Phóng viên, biên tập viên, sản xuất chương trình truyền thông', '2026-11-02 11:40:00', '2026-11-02 11:40:00', 'fa-newspaper');

-- --------------------------------------------------------

--
-- Table structure for table `job_skills`
--

CREATE TABLE `job_skills` (
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_skills`
--

INSERT INTO `job_skills` (`job_id`, `skill_id`, `is_required`, `created_at`) VALUES
(1, 4, 1, '2026-08-29 11:13:25'),
(1, 5, 1, '2026-08-29 11:13:25'),
(1, 6, 1, '2026-08-29 11:13:25'),
(1, 7, 1, '2026-08-29 11:13:25'),
(1, 9, 0, '2026-08-29 11:13:25'),
(2, 4, 1, '2026-08-29 11:13:45'),
(2, 5, 1, '2026-08-29 11:13:45'),
(2, 6, 1, '2026-08-29 11:13:45'),
(2, 7, 0, '2026-08-29 11:13:45'),
(3, 1, 1, '2026-08-29 11:13:56'),
(3, 2, 1, '2026-08-29 11:13:56'),
(3, 3, 1, '2026-08-29 11:13:56'),
(3, 11, 0, '2026-08-29 11:13:56'),
(3, 12, 0, '2026-08-29 11:13:56'),
(4, 3, 1, '2026-08-29 11:14:05'),
(4, 4, 1, '2026-08-29 11:14:05'),
(4, 5, 1, '2026-08-29 11:14:05'),
(4, 7, 0, '2026-08-29 11:14:05'),
(4, 9, 1, '2026-08-29 11:14:05'),
(5, 4, 1, '2026-08-29 11:14:14'),
(5, 5, 1, '2026-08-29 11:14:14'),
(5, 6, 1, '2026-08-29 11:14:14'),
(5, 7, 1, '2026-08-29 11:14:14'),
(5, 8, 0, '2026-08-29 11:14:14'),
(6, 4, 0, '2026-08-29 11:14:25'),
(6, 5, 1, '2026-08-29 11:14:25'),
(6, 7, 1, '2026-08-29 11:14:25'),
(6, 14, 0, '2026-08-29 11:14:25'),
(7, 1, 0, '2026-08-29 11:14:34'),
(7, 2, 0, '2026-08-29 11:14:34'),
(7, 15, 1, '2026-08-29 11:14:34'),
(8, 1, 1, '2026-08-29 11:14:45'),
(8, 2, 1, '2026-08-29 11:14:45'),
(8, 3, 1, '2026-08-29 11:14:45'),
(9, 4, 1, '2026-08-29 11:14:59'),
(9, 5, 1, '2026-08-29 11:14:59'),
(9, 6, 1, '2026-08-29 11:14:59'),
(9, 7, 1, '2026-08-29 11:14:59'),
(10, 1, 1, '2026-08-29 11:15:08'),
(10, 2, 1, '2026-08-29 11:15:08'),
(10, 3, 1, '2026-08-29 11:15:08'),
(10, 4, 0, '2026-08-29 11:15:08'),
(14, 30, 1, '2026-11-03 08:30:00'),
(15, 30, 1, '2026-11-03 08:35:00'),
(16, 30, 1, '2026-11-03 09:00:00'),
(17, 22, 1, '2026-11-03 09:30:00'),
(18, 26, 1, '2026-11-03 10:00:00'),
(19, 27, 1, '2026-11-04 08:20:00'),
(20, 26, 1, '2026-11-04 08:50:00'),
(21, 18, 1, '2026-11-04 09:20:00'),
(22, 18, 1, '2026-11-04 09:50:00'),
(23, 17, 1, '2026-11-05 08:20:00'),
(24, 25, 1, '2026-11-05 08:50:00'),
(25, 25, 1, '2026-11-05 09:20:00'),
(26, 23, 1, '2026-11-05 09:50:00'),
(27, 23, 1, '2026-11-06 08:20:00'),
(28, 15, 1, '2026-11-06 08:50:00'),
(29, 24, 1, '2026-11-06 09:20:00'),
(30, 24, 1, '2026-11-06 09:50:00'),
(31, 28, 1, '2026-11-07 08:20:00'),
(32, 28, 1, '2026-11-07 08:50:00'),
(33, 28, 1, '2026-11-07 09:20:00'),
(34, 28, 1, '2026-11-07 09:50:00'),
(35, 29, 1, '2026-11-08 08:20:00'),
(36, 29, 1, '2026-11-08 08:50:00'),
(37, 19, 1, '2026-11-08 09:20:00'),
(38, 19, 1, '2026-11-08 09:50:00'),
(39, 20, 1, '2026-11-09 08:20:00'),
(40, 15, 1, '2026-11-09 08:50:00'),
(41, 20, 1, '2026-11-09 09:20:00'),
(42, 20, 1, '2026-11-09 09:50:00'),
(43, 21, 1, '2026-11-10 08:20:00'),
(44, 16, 1, '2026-11-10 08:50:00'),
(45, 16, 1, '2026-11-10 09:20:00'),
(46, 14, 1, '2026-11-10 09:50:00'),
(47, 33, 1, '2026-11-11 08:20:00'),
(48, 13, 1, '2026-11-11 08:50:00'),
(49, 34, 1, '2026-11-11 09:20:00'),
(50, 31, 1, '2026-11-11 09:50:00'),
(51, 26, 1, '2026-11-12 08:20:00'),
(52, 35, 1, '2026-11-12 08:50:00'),
(53, 22, 1, '2026-11-12 09:20:00'),
(54, 22, 1, '2026-11-12 09:50:00'),
(55, 29, 1, '2026-11-13 08:20:00'),
(56, 25, 1, '2026-11-13 08:50:00'),
(57, 16, 1, '2026-11-13 09:20:00'),
(58, 11, 1, '2026-11-13 09:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_10_31_120000_create_auth_tables', 1),
(2, '2026_10_31_120001_create_cache_tables', 1),
(3, '2026_10_31_120002_create_queue_tables', 1),
(4, '2026_10_31_130000_add_auth_fields_to_users_table', 2),
(5, '2026_11_01_100000_create_candidates_table', 3),
(6, '2026_11_01_105000_reconcile_queue_tables', 4),
(7, '2026_11_01_110000_create_candidate_workflow_tables', 4),
(8, '2026_11_01_111000_add_applicant_contact_fields', 5),
(9, '2026_11_01_112000_add_employer_admin_workflow_fields', 6);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `reference_type`, `reference_id`, `is_read`, `created_at`) VALUES
(1, 1, 'application', 'Đơn ứng tuyển đang được xem xét', 'Đơn ứng tuyển PHP Backend Developer của bạn đang được nhà tuyển dụng xem xét.', 'application', 1, 0, '2026-08-29 11:16:31'),
(2, 2, 'interview', 'Bạn được mời phỏng vấn', 'Bạn được mời phỏng vấn vị trí Frontend Developer.', 'interview', 1, 0, '2026-08-29 11:16:31'),
(3, 3, 'application', 'Chúc mừng bạn!', 'Đơn ứng tuyển Backend PHP Developer của bạn đã được chấp nhận.', 'application', 4, 0, '2026-08-29 11:16:31'),
(4, 5, 'interview', 'Bạn được mời phỏng vấn', 'Bạn được mời phỏng vấn vị trí Fullstack Developer.', 'interview', 2, 1, '2026-08-29 11:16:31'),
(5, 6, 'application', 'Có ứng viên mới', 'Bạn vừa nhận được đơn ứng tuyển cho vị trí PHP Backend Developer.', 'application', 1, 0, '2026-08-29 11:16:31'),
(6, 7, 'application', 'Có ứng viên mới', 'Bạn vừa nhận được đơn ứng tuyển cho vị trí Frontend Developer.', 'application', 3, 0, '2026-08-29 11:16:31'),
(7, 11, 'job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', 'Trưởng phòng Kinh doanh (Sales Manager)', 'job', NULL, 0, '2026-11-01 08:17:51'),
(8, 13, 'job_approved', 'Cập nhật kiểm duyệt tin tuyển dụng', 'Trạng thái tin tuyển dụng của bạn đã được cập nhật.', 'job', 11, 0, '2026-11-01 10:18:56'),
(9, 11, 'job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', 'Thực Tập Sinh Fullstack Developer', 'job', NULL, 0, '2026-11-28 04:24:33'),
(10, 14, 'job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', 'Thực Tập Sinh Fullstack Developer', 'job', NULL, 1, '2026-11-28 04:24:33'),
(11, 13, 'job_approved', 'Cập nhật kiểm duyệt tin tuyển dụng', 'Trạng thái tin tuyển dụng của bạn đã được cập nhật.', 'job', 12, 0, '2026-11-28 04:25:26'),
(12, 13, 'company_verified', 'Cập nhật hồ sơ xác minh doanh nghiệp', 'Trạng thái hồ sơ doanh nghiệp đã được cập nhật.', 'company', 6, 0, '2026-11-28 05:09:32'),
(13, 11, 'job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', 'Thực tập sinh Business Analyst', 'job', 13, 0, '2026-11-29 02:53:30'),
(14, 14, 'job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', 'Thực tập sinh Business Analyst', 'job', 13, 1, '2026-11-29 02:53:30'),
(15, 16, 'job_approved', 'Cập nhật kiểm duyệt tin tuyển dụng', 'Trạng thái tin tuyển dụng của bạn đã được cập nhật.', 'job', 13, 0, '2026-11-29 02:54:15'),
(16, 16, 'company_verified', 'Cập nhật hồ sơ xác minh doanh nghiệp', 'Trạng thái hồ sơ doanh nghiệp đã được cập nhật.', 'company', 7, 0, '2026-11-29 02:54:56'),
(17, 12, 'application_interview', 'Cập nhật hồ sơ ứng tuyển', 'Hồ sơ ứng tuyển của bạn được mời phỏng vấn.', 'application', 10, 1, '2026-11-29 02:57:59'),
(18, 12, 'interview_scheduled', 'Bạn có lịch phỏng vấn mới', 'Nhà tuyển dụng đã mời bạn phỏng vấn lúc 30/11/2026 22:02.', 'application', 10, 1, '2026-11-29 03:02:17'),
(19, 12, 'interview_accepted', 'Kết quả phỏng vấn', 'Kết quả phỏng vấn của bạn: đã được chấp nhận.', 'application', 10, 1, '2026-11-29 03:03:36'),
(20, 37, 'application', 'Có ứng viên mới', 'Bác sĩ Nguyễn Tuấn Minh vừa ứng tuyển vị trí Bác sĩ Đa khoa Khám bệnh.', 'application', 11, 0, '2026-11-14 08:00:00'),
(21, 17, 'interview', 'Mời phỏng vấn', 'Bệnh viện Đa khoa Quốc tế Thu Cúc mời bạn phỏng vấn vào 02/12/2026 09:00.', 'interview', 5, 0, '2026-11-15 09:00:00'),
(22, 49, 'application', 'Có ứng viên mới', 'Đặng Thu Lan vừa ứng tuyển vị trí Kế toán Tổng hợp & Thuế.', 'application', 12, 1, '2026-11-14 08:15:00'),
(23, 18, 'application', 'Chúc mừng trúng tuyển!', 'Hồ sơ ứng tuyển Kế toán Tổng hợp & Thuế tại MISA của bạn đã được chấp nhận.', 'application', 12, 0, '2026-11-16 10:00:00'),
(24, 42, 'application', 'Có ứng viên mới', 'Bùi Hoàng Nam vừa ứng tuyển vị trí Kỹ sư Giám sát Thi công Xây dựng.', 'application', 13, 0, '2026-11-14 08:30:00'),
(25, 19, 'interview', 'Mời phỏng vấn', 'Tập đoàn Xây dựng Hòa Bình mời bạn phỏng vấn trực tiếp vào 03/12/2026.', 'interview', 7, 0, '2026-11-15 11:00:00'),
(26, 41, 'application', 'Có ứng viên mới', 'Ngô Thị Mai vừa ứng tuyển vị trí Chuyên viên Pháp chế Hợp đồng.', 'application', 14, 0, '2026-11-14 08:45:00'),
(27, 20, 'interview', 'Mời phỏng vấn', 'Công ty Luật TNHH Vilaf Hồng Đức mời bạn phỏng vấn vào 03/12/2026.', 'interview', 8, 0, '2026-11-15 14:00:00'),
(28, 38, 'application', 'Có ứng viên mới', 'Dương Quốc Anh vừa ứng tuyển vị trí Giáo viên Luyện thi IELTS (7.5+).', 'application', 15, 1, '2026-11-14 09:00:00'),
(29, 21, 'application', 'Chúc mừng trúng tuyển!', 'Bạn đã trúng tuyển vị trí Giáo viên Luyện thi IELTS tại IELTS Fighter.', 'application', 15, 0, '2026-11-16 09:30:00'),
(30, 47, 'application', 'Có ứng viên mới', 'Lý Thanh Hà vừa ứng tuyển vị trí Performance Digital Marketing Specialist.', 'application', 16, 0, '2026-11-14 09:15:00'),
(31, 22, 'interview', 'Mời phỏng vấn', 'Ogilvy Việt Nam mời bạn phỏng vấn trực tuyến vào 04/12/2026.', 'interview', 10, 0, '2026-11-15 15:00:00'),
(32, 24, 'interview', 'Mời phỏng vấn', 'Ogilvy Việt Nam mời bạn phỏng vấn vị trí Senior Graphic Designer.', 'interview', 11, 0, '2026-11-15 16:00:00'),
(33, 39, 'application', 'Có ứng viên mới', 'Vũ Đức Thành vừa ứng tuyển vị trí Chuyên viên Quan hệ Khách hàng Doanh nghiệp.', 'application', 19, 1, '2026-11-14 10:00:00'),
(34, 25, 'application', 'Chúc mừng trúng tuyển!', 'Ngân hàng ACB đã chấp nhận hồ sơ ứng tuyển của bạn.', 'application', 19, 0, '2026-11-16 11:00:00'),
(35, 26, 'interview', 'Mời phỏng vấn', 'TopCV Việt Nam mời bạn phỏng vấn vị trí Chuyên viên Tuyển dụng Cấp cao.', 'interview', 13, 0, '2026-11-15 10:30:00'),
(36, 27, 'interview', 'Mời phỏng vấn', 'Golden Gate Group mời bạn phỏng vấn vị trí Quản lý Chuỗi Nhà hàng.', 'interview', 14, 0, '2026-11-15 13:30:00'),
(37, 29, 'application', 'Chúc mừng trúng tuyển!', 'Tập đoàn Lộc Trời đã chấp nhận đơn ứng tuyển Kỹ sư Nông nghiệp của bạn.', 'application', 23, 0, '2026-11-16 14:00:00'),
(38, 30, 'interview', 'Mời phỏng vấn', 'VNG Corporation mời bạn phỏng vấn vị trí Chuyên viên Phân tích Tài chính.', 'interview', 16, 0, '2026-11-15 09:30:00'),
(39, 31, 'interview', 'Mời phỏng vấn', 'Viettel Software mời bạn phỏng vấn vị trí Senior Java Microservices Developer.', 'interview', 17, 0, '2026-11-15 10:00:00'),
(40, 32, 'application', 'Chúc mừng trúng tuyển!', 'Deloitte Việt Nam đã chấp nhận hồ sơ Trợ lý Kiểm toán của bạn.', 'application', 26, 0, '2026-11-16 15:00:00'),
(41, 33, 'interview', 'Mời phỏng vấn', 'AA Corporation mời bạn phỏng vấn vị trí Kiến trúc sư Chủ trì Thiết kế.', 'interview', 19, 0, '2026-11-15 14:30:00'),
(42, 34, 'interview', 'Mời phỏng vấn', 'Ogilvy Việt Nam mời bạn phỏng vấn vị trí Creative Content Creator.', 'interview', 20, 0, '2026-11-15 15:30:00'),
(43, 35, 'application', 'Chúc mừng trúng tuyển!', 'Vinamilk đã chấp nhận hồ sơ Chuyên viên Xuất nhập khẩu & Logistics của bạn.', 'application', 29, 0, '2026-11-16 16:00:00'),
(44, 36, 'interview', 'Mời phỏng vấn', 'Hệ thống Nhà thuốc FPT Long Châu mời bạn phỏng vấn vị trí Dược sĩ Tư vấn.', 'interview', 22, 0, '2026-11-15 16:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `queue_jobs`
--

CREATE TABLE `queue_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saved_jobs`
--

CREATE TABLE `saved_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saved_jobs`
--

INSERT INTO `saved_jobs` (`id`, `candidate_id`, `job_id`, `created_at`) VALUES
(1, 1, 1, '2026-08-29 11:16:20'),
(2, 1, 5, '2026-08-29 11:16:20'),
(3, 2, 3, '2026-08-29 11:16:20'),
(4, 3, 5, '2026-08-29 11:16:20'),
(5, 4, 7, '2026-08-29 11:16:20'),
(6, 5, 4, '2026-08-29 11:16:20'),
(7, 5, 9, '2026-08-29 11:16:20'),
(8, 6, 10, '2026-10-31 21:14:06'),
(9, 6, 12, '2026-11-28 04:27:08'),
(10, 6, 13, '2026-11-29 02:56:16'),
(11, 9, 14, '2026-11-13 10:00:00'),
(12, 10, 23, '2026-11-13 10:05:00'),
(13, 11, 26, '2026-11-13 10:10:00'),
(14, 12, 24, '2026-11-13 10:15:00'),
(15, 13, 17, '2026-11-13 10:20:00'),
(16, 14, 37, '2026-11-13 10:25:00'),
(17, 15, 29, '2026-11-13 10:30:00'),
(18, 16, 28, '2026-11-13 10:35:00'),
(19, 17, 19, '2026-11-13 10:40:00'),
(20, 18, 43, '2026-11-13 10:45:00'),
(21, 19, 34, '2026-11-13 10:50:00'),
(22, 20, 32, '2026-11-13 10:55:00'),
(23, 21, 35, '2026-11-13 11:00:00'),
(24, 22, 48, '2026-11-13 11:05:00'),
(25, 23, 46, '2026-11-13 11:10:00'),
(26, 24, 21, '2026-11-13 11:15:00'),
(27, 25, 27, '2026-11-13 11:20:00'),
(28, 26, 39, '2026-11-13 11:25:00'),
(29, 27, 50, '2026-11-13 11:30:00'),
(30, 28, 16, '2026-11-13 11:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'HTML', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(2, 'CSS', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(3, 'JavaScript', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(4, 'PHP', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(5, 'MySQL', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(6, 'Laravel', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(7, 'Git', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(8, 'Docker', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(9, 'REST API', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(10, 'Bootstrap', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(11, 'React', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(12, 'Vue.js', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(13, 'Python', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(14, 'Java', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(15, 'Figma', '2026-08-29 11:10:49', '2026-08-29 11:10:49'),
(16, 'Excel nâng cao', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(17, 'Phần mềm kế toán MISA', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(18, 'Phân tích báo cáo tài chính', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(19, 'Digital Marketing & Ads', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(20, 'Sáng tạo nội dung (Content)', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(21, 'Tuyển dụng & Phỏng vấn', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(22, 'Tiếng Anh giao tiếp (IELTS 7.0+)', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(23, 'AutoCAD & Revit', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(24, 'SolidWorks & CAD/CAM', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(25, 'Tư vấn & Soạn thảo hợp đồng', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(26, 'Chăm sóc khách hàng', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(27, 'Nghiệp vụ tín dụng ngân hàng', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(28, 'Quản trị nhà hàng – khách sạn', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(29, 'Kỹ thuật trồng trọt & BVTV', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(30, 'Khám chữa bệnh & Tư vấn dược', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(31, 'Quản trị chuỗi cung ứng', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(32, 'Node.js', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(33, 'C# / ASP.NET Core', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(34, 'Power BI', '2026-11-02 11:45:00', '2026-11-02 11:45:00'),
(35, 'Quản lý dự án (Agile/Scrum)', '2026-11-02 11:45:00', '2026-11-02 11:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('candidate','employer','admin') NOT NULL DEFAULT 'candidate',
  `status` enum('active','blocked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `name` varchar(255) NOT NULL DEFAULT '',
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`, `name`, `remember_token`) VALUES
(1, 'nguyenvana@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'candidate', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(2, 'tranthib@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'candidate', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(3, 'levanc@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'candidate', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(4, 'phamthid@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'candidate', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(5, 'hoangvane@gmail.com', '$2y$12$UjUJWLaCb6bKwdtj0ACFIOElgjNN2ZgM9Wmt0HjhpdnTC2DbVRsrO', 'candidate', 'active', '2026-08-29 11:09:20', '2026-11-28 04:18:11', '', NULL),
(6, 'hr@techviet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'employer', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(7, 'hr@greencloud.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'employer', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(8, 'hr@fintechvn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'employer', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(9, 'hr@designhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'employer', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(10, 'hr@edutech.com', '$2y$12$ma6kDoFWblOzSAgte/1HDuyOngWSTCq5DVmS1B7TzXvP1J5LAPmtq', 'employer', 'active', '2026-08-29 11:09:20', '2026-11-28 04:19:22', '', NULL),
(11, 'admin@jobhub.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC6q3wJ9v8nQzF0mW5W', 'admin', 'active', '2026-08-29 11:09:20', '2026-08-29 11:09:20', '', NULL),
(12, 'dohuyen09112005@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-10-31 06:30:00', '2026-10-31 06:30:00', 'Huyền Đỗ', NULL),
(13, 'dohuyenhr@gmail.com', '$2y$12$gr8d9rJDM5scuH0I1/Pd9.nEL8GGvV0sWixx6Nt.UTHUyye7HAim2', 'employer', 'active', '2026-11-01 08:15:10', '2026-11-01 08:15:10', 'Huyền HR', NULL),
(14, 'dohuyenadmin@gmail.com', '$2y$12$w7WeiL15.3f3LIUiDtSLiehYNcg2czQLvu27tRAcHywMu2Xtjs0XW', 'admin', 'active', '2026-11-01 08:19:56', '2026-11-01 15:20:18', 'Huyền admin', NULL),
(15, 'hang@gmail.com', '$2y$12$juiWCkaVM06PZCz7yuosVuW0uykHS6qMUfnriD9UBqpX5yBLMeIYW', 'candidate', 'active', '2026-11-22 17:55:42', '2026-11-22 17:55:42', 'Trần Hằng', NULL),
(16, 'hanghr@gmail.com', '$2y$12$UlrFSR1nvqzi7xIRFy9xyO2OZa67PCbD37TMtfHBmcHr1YKt1Wbti', 'employer', 'active', '2026-11-22 17:59:47', '2026-11-22 17:59:47', 'Hằng', NULL),
(17, 'bs.nguyentuanminh@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:00:00', '2026-11-29 10:51:56', 'Nguyễn Tuấn Minh', NULL),
(18, 'kt.dangthulan@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:05:00', '2026-11-29 10:51:56', 'Đặng Thu Lan', NULL),
(19, 'xd.buihoangnam@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:10:00', '2026-11-29 10:51:56', 'Bùi Hoàng Nam', NULL),
(20, 'luat.ngothimai@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:15:00', '2026-11-29 10:51:56', 'Ngô Thị Mai', NULL),
(21, 'gv.duongquocanh@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:20:00', '2026-11-29 10:51:56', 'Dương Quốc Anh', NULL),
(22, 'mkt.lythanhha@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:25:00', '2026-11-29 10:51:56', 'Lý Thanh Hà', NULL),
(23, 'ck.truongvanhung@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:30:00', '2026-11-29 10:51:56', 'Trương Văn Hùng', NULL),
(24, 'ds.phanngoclinh@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:35:00', '2026-11-29 10:51:56', 'Phan Ngọc Linh', NULL),
(25, 'nh.vuducthanh@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:40:00', '2026-11-29 10:51:56', 'Vũ Đức Thành', NULL),
(26, 'hr.hoangthuytrang@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:45:00', '2026-11-29 10:51:56', 'Hoàng Thùy Trang', NULL),
(27, 'fb.dinhtrungkien@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:50:00', '2026-11-29 10:51:56', 'Đinh Trung Kiên', NULL),
(28, 'dl.trinhminhchau@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 08:55:00', '2026-11-29 10:51:56', 'Trịnh Minh Châu', NULL),
(29, 'nn.maixuantruong@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:00:00', '2026-11-29 10:51:56', 'Mai Xuân Trường', NULL),
(30, 'da.lamphuongthao@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:05:00', '2026-11-29 10:51:56', 'Lâm Phương Thảo', NULL),
(31, 'it.chautuananh@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:10:00', '2026-11-29 10:51:56', 'Châu Tuấn Anh', NULL),
(32, 'kiemtoan.quynhnhu@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:15:00', '2026-11-29 10:51:56', 'Tôn Nữ Quỳnh Như', NULL),
(33, 'kts.homanhcuong@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:20:00', '2026-11-29 10:51:56', 'Hồ Mạnh Cường', NULL),
(34, 'media.luongbaongoc@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:25:00', '2026-11-29 10:51:56', 'Lương Bảo Ngọc', NULL),
(35, 'hc.taquanghuy@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:30:00', '2026-11-29 10:51:56', 'Tạ Quang Huy', NULL),
(36, 'duoc.caothiyen@gmail.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'candidate', 'active', '2026-11-02 09:35:00', '2026-11-29 10:51:56', 'Cao Thị Yến', NULL),
(37, 'hr@thucuchospital.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:00:00', '2026-11-29 10:51:56', 'HR Bệnh viện Thu Cúc', NULL),
(38, 'hr@ieltsfighter.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:05:00', '2026-11-29 10:51:56', 'HR IELTS Fighter', NULL),
(39, 'hr@acb.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:10:00', '2026-11-29 10:51:56', 'HR Ngân hàng ACB', NULL),
(40, 'hr@deloittevn.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:15:00', '2026-11-29 10:51:56', 'HR Deloitte Việt Nam', NULL),
(41, 'hr@vilaf.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:20:00', '2026-11-29 10:51:56', 'HR Công ty Luật Vilaf', NULL),
(42, 'hr@hbcg.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:25:00', '2026-11-29 10:51:56', 'HR Xây dựng Hòa Bình', NULL),
(43, 'hr@thacoindustries.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:30:00', '2026-11-29 10:51:56', 'HR Thaco Industries', NULL),
(44, 'hr@muongthanh.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:35:00', '2026-11-29 10:51:56', 'HR Khách sạn Mường Thanh', NULL),
(45, 'hr@ggg.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:40:00', '2026-11-29 10:51:56', 'HR Golden Gate Group', NULL),
(46, 'hr@loctroi.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:45:00', '2026-11-29 10:51:56', 'HR Tập đoàn Lộc Trời', NULL),
(47, 'hr@ogilvyvn.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:50:00', '2026-11-29 10:51:56', 'HR Ogilvy Việt Nam', NULL),
(48, 'hr@viettelsoftware.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 10:55:00', '2026-11-29 10:51:56', 'HR Viettel Software', NULL),
(49, 'hr@misa.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:00:00', '2026-11-29 10:51:56', 'HR Công ty MISA', NULL),
(50, 'hr@topcv.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:05:00', '2026-11-29 10:51:56', 'HR TopCV Việt Nam', NULL),
(51, 'hr@aacorp.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:10:00', '2026-11-29 10:51:56', 'HR Kiến trúc AA Corp', NULL),
(52, 'hr@nhathuoclongchau.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:15:00', '2026-11-29 10:51:56', 'HR FPT Long Châu', NULL),
(53, 'hr@vietravel.com', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:20:00', '2026-11-29 10:51:56', 'HR Du lịch Vietravel', NULL),
(54, 'hr@vinamilk.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:25:00', '2026-11-29 10:51:56', 'HR Vinamilk', NULL),
(55, 'hr@manpower.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:30:00', '2026-11-29 10:51:56', 'HR ManpowerGroup VN', NULL),
(56, 'hr@vng.com.vn', '$2y$12$CxPErwbgeMkrgxy0mcqlUOoAWB3n85V7Ad49O46iTCNszlCmS7qBe', 'employer', 'active', '2026-11-02 11:35:00', '2026-11-29 10:51:56', 'HR VNG Corporation', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_application_job_candidate` (`job_id`,`candidate_id`),
  ADD KEY `idx_applications_job` (`job_id`),
  ADD KEY `idx_applications_candidate` (`candidate_id`),
  ADD KEY `idx_applications_cv` (`cv_id`),
  ADD KEY `idx_applications_status` (`status`),
  ADD KEY `idx_applications_applied_at` (`applied_at`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_candidates_user` (`user_id`),
  ADD KEY `idx_candidates_name` (`full_name`);

--
-- Indexes for table `candidate_preferences`
--
ALTER TABLE `candidate_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `candidate_preferences_candidate_id_unique` (`candidate_id`);

--
-- Indexes for table `candidate_skills`
--
ALTER TABLE `candidate_skills`
  ADD PRIMARY KEY (`candidate_id`,`skill_id`),
  ADD KEY `idx_candidate_skills_skill` (`skill_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_companies_user` (`user_id`),
  ADD KEY `idx_companies_name` (`name`),
  ADD KEY `idx_companies_status` (`status`);

--
-- Indexes for table `cvs`
--
ALTER TABLE `cvs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cvs_candidate` (`candidate_id`),
  ADD KEY `idx_cvs_default` (`candidate_id`,`is_default`);

--
-- Indexes for table `educations`
--
ALTER TABLE `educations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_educations_candidate` (`candidate_id`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_experiences_candidate` (`candidate_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_interviews_application` (`application_id`),
  ADD KEY `idx_interviews_scheduled_at` (`scheduled_at`),
  ADD KEY `idx_interviews_status` (`status`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_jobs_company` (`company_id`),
  ADD KEY `idx_jobs_category` (`category_id`),
  ADD KEY `idx_jobs_status` (`status`),
  ADD KEY `idx_jobs_location` (`location`),
  ADD KEY `idx_jobs_deadline` (`deadline`),
  ADD KEY `idx_jobs_created_at` (`created_at`),
  ADD KEY `idx_jobs_search` (`status`,`category_id`,`location`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_categories`
--
ALTER TABLE `job_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_job_categories_name` (`name`);

--
-- Indexes for table `job_skills`
--
ALTER TABLE `job_skills`
  ADD PRIMARY KEY (`job_id`,`skill_id`),
  ADD KEY `idx_job_skills_skill` (`skill_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user` (`user_id`),
  ADD KEY `idx_notifications_read` (`user_id`,`is_read`),
  ADD KEY `idx_notifications_created` (`created_at`);

--
-- Indexes for table `queue_jobs`
--
ALTER TABLE `queue_jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `queue_jobs_queue_index` (`queue`);

--
-- Indexes for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_saved_job` (`candidate_id`,`job_id`),
  ADD KEY `idx_saved_jobs_job` (`job_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_skills_name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `candidate_preferences`
--
ALTER TABLE `candidate_preferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `cvs`
--
ALTER TABLE `cvs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `educations`
--
ALTER TABLE `educations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `job_categories`
--
ALTER TABLE `job_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `queue_jobs`
--
ALTER TABLE `queue_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `fk_applications_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_applications_cv` FOREIGN KEY (`cv_id`) REFERENCES `cvs` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_applications_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `fk_candidates_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `candidate_preferences`
--
ALTER TABLE `candidate_preferences`
  ADD CONSTRAINT `candidate_preferences_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `candidate_skills`
--
ALTER TABLE `candidate_skills`
  ADD CONSTRAINT `fk_candidate_skills_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_candidate_skills_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `fk_companies_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cvs`
--
ALTER TABLE `cvs`
  ADD CONSTRAINT `fk_cvs_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `educations`
--
ALTER TABLE `educations`
  ADD CONSTRAINT `fk_educations_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `experiences`
--
ALTER TABLE `experiences`
  ADD CONSTRAINT `fk_experiences_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `interviews`
--
ALTER TABLE `interviews`
  ADD CONSTRAINT `fk_interviews_application` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `fk_jobs_category` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jobs_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `job_skills`
--
ALTER TABLE `job_skills`
  ADD CONSTRAINT `fk_job_skills_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_job_skills_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD CONSTRAINT `fk_saved_jobs_candidate` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_saved_jobs_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
