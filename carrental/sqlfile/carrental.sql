-- Ryde India - Car Rental Portal Database Schema & Seed Data
-- Compatible with MySQL 5.7+ / MariaDB 10.3+ (XAMPP)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+05:30";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `admin`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'admin', '5c428d8875d2948607f3e3fe134d71b4', '2026-12-01 10:00:00');

-- --------------------------------------------------------
-- Table structure for table `tblbrands`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblbrands`;
CREATE TABLE `tblbrands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `BrandName` varchar(120) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblbrands` (`id`, `BrandName`, `CreationDate`) VALUES
(1, 'Maruti Suzuki', '2026-01-10 09:00:00'),
(2, 'Tata Motors', '2026-01-10 09:05:00'),
(3, 'Mahindra', '2026-01-10 09:10:00'),
(4, 'Hyundai', '2026-01-10 09:15:00'),
(5, 'Toyota', '2026-01-10 09:20:00'),
(6, 'Kia', '2026-01-10 09:25:00'),
(7, 'Honda', '2026-01-10 09:30:00');

-- --------------------------------------------------------
-- Table structure for table `tblvehicles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblvehicles`;
CREATE TABLE `tblvehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `VehiclesTitle` varchar(150) DEFAULT NULL,
  `VehiclesBrand` int(11) DEFAULT NULL,
  `VehiclesOverview` longtext,
  `PricePerDay` int(11) DEFAULT NULL,
  `FuelType` varchar(100) DEFAULT NULL,
  `ModelYear` int(6) DEFAULT NULL,
  `SeatingCapacity` int(11) DEFAULT NULL,
  `BodyType` varchar(50) DEFAULT 'SUV',
  `Transmission` varchar(30) DEFAULT 'Manual',
  `Mileage` varchar(40) DEFAULT '18.0 km/l',
  `City` varchar(80) DEFAULT 'Bengaluru',
  `SecurityDeposit` int(11) DEFAULT 3000,
  `FreeKmsPerDay` int(11) DEFAULT 250,
  `ExtraKmRate` int(11) DEFAULT 12,
  `RegistrationNo` varchar(30) DEFAULT NULL,
  `IsFeatured` tinyint(1) DEFAULT 0,
  `Vimage1` varchar(120) DEFAULT NULL,
  `Vimage2` varchar(120) DEFAULT NULL,
  `Vimage3` varchar(120) DEFAULT NULL,
  `Vimage4` varchar(120) DEFAULT NULL,
  `Vimage5` varchar(120) DEFAULT NULL,
  `AirConditioner` int(11) DEFAULT 1,
  `PowerDoorLocks` int(11) DEFAULT 1,
  `AntiLockBrakingSystem` int(11) DEFAULT 1,
  `BrakeAssist` int(11) DEFAULT 1,
  `PowerSteering` int(11) DEFAULT 1,
  `DriverAirbag` int(11) DEFAULT 1,
  `PassengerAirbag` int(11) DEFAULT 1,
  `PowerWindows` int(11) DEFAULT 1,
  `CDPlayer` int(11) DEFAULT 1,
  `CentralLocking` int(11) DEFAULT 1,
  `CrashSensor` int(11) DEFAULT 1,
  `LeatherSeats` int(11) DEFAULT 0,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblvehicles` (`id`, `VehiclesTitle`, `VehiclesBrand`, `VehiclesOverview`, `PricePerDay`, `FuelType`, `ModelYear`, `SeatingCapacity`, `BodyType`, `Transmission`, `Mileage`, `City`, `SecurityDeposit`, `FreeKmsPerDay`, `ExtraKmRate`, `RegistrationNo`, `IsFeatured`, `Vimage1`, `Vimage2`, `Vimage3`, `Vimage4`, `Vimage5`, `AirConditioner`, `PowerDoorLocks`, `AntiLockBrakingSystem`, `BrakeAssist`, `PowerSteering`, `DriverAirbag`, `PassengerAirbag`, `PowerWindows`, `CDPlayer`, `CentralLocking`, `CrashSensor`, `LeatherSeats`) VALUES
(1, 'Swift ZXi+ AMT', 1, 'India\'s favourite agile city hatchback equipped with 1.2L Z-Series DualJet petrol engine, smooth AMT automatic gearbox, wireless Apple CarPlay & Android Auto, 6 airbags, and FASTag enabled for effortless city and weekend highway drives.', 1299, 'Petrol', 2024, 5, 'Hatchback', 'AMT', '22.5 km/l', 'Bengaluru', 2500, 250, 9, 'KA-01-RY-1102', 1, 'maruti-swift.jpg', 'maruti-baleno.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0),
(2, 'Baleno Alpha CVT', 1, 'Spacious Nexa premium hatchback featuring a 360-degree camera, Head-Up Display, 9-inch SmartPlay Pro+ touchscreen, cruise control, and plush cabin comfort ideal for airport transfers and intercity business commutes.', 1499, 'Petrol', 2024, 5, 'Hatchback', 'Automatic', '22.9 km/l', 'Mumbai', 3000, 250, 10, 'MH-01-RY-2408', 0, 'maruti-baleno.jpg', 'maruti-swift.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(3, 'Ertiga ZXi+ Smart Hybrid CNG', 1, 'India\'s most reliable 7-seater family MPV with factory-fitted S-CNG + Petrol dual fuel, roof-mounted rear AC vents for all 3 rows, flexible luggage space, and exceptional highway fuel economy for group road trips.', 2199, 'CNG', 2024, 7, 'MPV', 'Manual', '26.1 km/kg', 'Delhi NCR', 3500, 300, 12, 'DL-01-RY-3319', 1, 'maruti-ertiga.jpg', 'toyota-innova-hycross.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0),
(4, 'Nexon EV Empowered+ LR', 2, 'Zero-emission electric SUV with 465 km ARAI range, 12.3-inch Harman touchscreen, ventilated front seats, multi-mode regen braking, and CCS2 fast charging support across major Indian expressways. Includes complimentary hub top-up.', 2499, 'Electric', 2025, 5, 'Electric', 'Automatic', '465 km/charge', 'Bengaluru', 4000, 280, 11, 'KA-03-EV-4092', 1, 'tata-nexon-ev.jpg', 'tata-harrier.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(5, 'Harrier Fearless+ Dark', 2, '5-Star Global NCAP rated flagship Tata SUV powered by the Kryotec 2.0L Turbo Diesel engine, ADAS Level 2 safety suite, panoramic sunroof, JBL 10-speaker audio, and commanding highway presence.', 3499, 'Diesel', 2024, 5, 'SUV', 'Automatic', '16.8 km/l', 'Pune', 5000, 300, 15, 'MH-12-RY-5521', 1, 'tata-harrier.jpg', 'tata-nexon-ev.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(6, 'Thar LX 4x4 Hard Top', 3, 'Iconic 4x4 lifestyle SUV built for Goa coastal drives, Sahyadri ghats, and Himalayan trails. Features shift-on-fly 4WD low-range transfer case, mHawk 130 bhp diesel automatic, washable cabin floor, and roof speakers.', 3999, 'Diesel', 2024, 4, 'SUV', 'Automatic', '15.2 km/l', 'Goa', 6000, 250, 16, 'GA-03-RY-7744', 1, 'mahindra-thar.jpg', 'mahindra-xuv700.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0),
(7, 'XUV700 AX7L AWD', 3, '7-seater luxury performance SUV with dual 10.25-inch AdrenoX screens, Sony 12-speaker 3D surround sound, Level 2 ADAS with adaptive cruise control, panoramic Skyroof, and All-Wheel Drive confidence.', 4299, 'Diesel', 2025, 7, 'SUV', 'Automatic', '16.5 km/l', 'Delhi NCR', 6000, 300, 18, 'DL-03-RY-8801', 1, 'mahindra-xuv700.jpg', 'mahindra-thar.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(8, 'Creta SX(O) IVT', 4, 'India\'s best-selling mid-size SUV refined with panoramic sunroof, Bose 8-speaker sound, ventilated front seats, 360-degree blind-view monitor, and ultra-smooth IVT transmission.', 2599, 'Petrol', 2024, 5, 'SUV', 'CVT', '18.4 km/l', 'Hyderabad', 4000, 250, 13, 'TS-09-RY-6210', 1, 'hyundai-creta.jpg', 'kia-seltos.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(9, 'i20 N Line N8 DCT', 4, 'Enthusiast-tuned turbo-petrol hot hatch with 7-speed DCT paddle shifters, sporty twin-tip exhaust note, all-wheel disc brakes, Bose audio, and precision highway handling.', 1799, 'Petrol', 2024, 5, 'Hatchback', 'DCT', '20.2 km/l', 'Chennai', 3000, 250, 11, 'TN-01-RY-1905', 0, 'hyundai-i20.jpg', 'hyundai-creta.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(10, 'City ZX e:HEV Hybrid', 7, 'Executive strong-hybrid sedan delivering 27.1 km/l real-world efficiency, Honda Sensing ADAS, whisper-quiet EV city creep, spacious rear legroom, and generous 506L boot space.', 2699, 'Petrol', 2024, 5, 'Sedan', 'e-CVT', '27.1 km/l', 'Mumbai', 4000, 250, 13, 'MH-02-RY-4812', 0, 'honda-city.jpg', 'hyundai-creta.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(11, 'Seltos GTX+ Tech Line', 6, 'Feature-packed urban SUV featuring dual-zone climate control, ADAS safety suite, heads-up display, 10.25-inch navigation cluster, and punchy 1.5L CRDi diesel automatic powertrain.', 2799, 'Diesel', 2024, 5, 'SUV', 'Automatic', '19.1 km/l', 'Jaipur', 4500, 280, 14, 'RJ-14-RY-5034', 0, 'kia-seltos.jpg', 'hyundai-creta.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(12, 'Innova Hycross ZX(O)', 5, 'Premium 7-seater self-charging hybrid MPV with Ottoman captain seats, dual-pane sunroof, Toyota Safety Sense, and unmatched ride comfort for family weddings, corporate delegations, and long outstation tours.', 4499, 'Petrol', 2025, 7, 'MPV', 'e-CVT', '23.2 km/l', 'Bengaluru', 6000, 300, 18, 'KA-05-RY-9018', 1, 'toyota-innova-hycross.jpg', 'toyota-fortuner.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(13, 'Fortuner Legender 4x4', 5, 'Flagship body-on-frame luxury SUV powered by 2.8L 204 PS diesel with 500 Nm torque, 4x4 drive modes, sequential LED indicators, ventilated seats, and unmatched VIP road stature across India.', 6499, 'Diesel', 2024, 7, 'SUV', 'Automatic', '14.2 km/l', 'Chandigarh', 10000, 300, 24, 'CH-01-RY-9991', 1, 'toyota-fortuner.jpg', 'toyota-innova-hycross.jpg', '', '', '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1);

-- --------------------------------------------------------
-- Table structure for table `tblusers`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblusers`;
CREATE TABLE `tblusers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `FullName` varchar(120) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `ContactNo` char(15) DEFAULT NULL,
  `dob` varchar(100) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `City` varchar(100) DEFAULT NULL,
  `State` varchar(80) DEFAULT NULL,
  `Country` varchar(100) DEFAULT 'India',
  `DrivingLicenseNo` varchar(40) DEFAULT NULL,
  `RegDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblusers` (`id`, `FullName`, `EmailId`, `Password`, `ContactNo`, `dob`, `Address`, `City`, `State`, `Country`, `DrivingLicenseNo`, `RegDate`) VALUES
(1, 'Mohit Manik Bhatt', 'test@gmail.com', '5c428d8875d2948607f3e3fe134d71b4', '9876543210', '14/08/1994', '42, 12th Main Road, Indiranagar', 'Bengaluru', 'Karnataka', 'India', 'KA01-20160048291', '2026-01-15 10:15:00'),
(2, 'Priya Nair', 'priya.nair@rydeindia.in', '5c428d8875d2948607f3e3fe134d71b4', '9820411290', '22/11/1996', '18, Pali Hill, Bandra West', 'Mumbai', 'Maharashtra', 'India', 'MH02-20180019344', '2026-02-04 14:20:00'),
(3, 'Rohan Deshmukh', 'rohan.deshmukh@rydeindia.in', '5c428d8875d2948607f3e3fe134d71b4', '9811223344', '03/05/1991', 'B-24, Greater Kailash Part 1', 'Delhi NCR', 'Delhi', 'India', 'DL03-20140072815', '2026-03-11 11:45:00'),
(4, 'Ananya Iyer', 'ananya.iyer@rydeindia.in', '5c428d8875d2948607f3e3fe134d71b4', '9840987654', '19/09/1995', '9, Jubilee Hills Road No. 36', 'Hyderabad', 'Telangana', 'India', 'TS09-20170031902', '2026-04-18 16:30:00');

-- --------------------------------------------------------
-- Table structure for table `tblbooking`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblbooking`;
CREATE TABLE `tblbooking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `BookingNumber` varchar(30) DEFAULT NULL,
  `userEmail` varchar(100) DEFAULT NULL,
  `VehicleId` int(11) DEFAULT NULL,
  `FromDate` varchar(20) DEFAULT NULL,
  `ToDate` varchar(20) DEFAULT NULL,
  `PickupLocation` varchar(120) DEFAULT 'Bengaluru',
  `RentalType` varchar(30) DEFAULT 'Self-Drive',
  `TotalDays` int(11) DEFAULT 1,
  `TotalAmount` int(11) DEFAULT 0,
  `GSTAmount` int(11) DEFAULT 0,
  `SecurityDeposit` int(11) DEFAULT 0,
  `PaymentStatus` varchar(40) DEFAULT 'Pay at Pickup',
  `PaymentMethod` varchar(40) DEFAULT 'Pay at Pickup',
  `PaymentRef` varchar(120) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `Status` int(11) DEFAULT 0,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblbooking` (`id`, `BookingNumber`, `userEmail`, `VehicleId`, `FromDate`, `ToDate`, `PickupLocation`, `RentalType`, `TotalDays`, `TotalAmount`, `GSTAmount`, `SecurityDeposit`, `PaymentStatus`, `PaymentMethod`, `PaymentRef`, `message`, `Status`, `PostingDate`) VALUES
(1, 'RYDE-2026-1001', 'test@gmail.com', 4, '2026-12-10', '2026-12-13', 'Bengaluru', 'Self-Drive', 3, 7872, 375, 4000, 'Paid Online', 'UPI', 'UTR634019284712', 'Weekend Coorg family drive, pickup at Indiranagar hub 9 AM.', 1, '2026-11-28 11:15:00'),
(2, 'RYDE-2026-1002', 'priya.nair@rydeindia.in', 10, '2026-12-15', '2026-12-17', 'Mumbai', 'Chauffeur-Driven', 2, 7348, 350, 0, 'Paid Online', 'UPI', 'UTR634055901234', 'Airport pickup Terminal 2 & Pune Expressway round trip.', 1, '2026-11-30 16:40:00'),
(3, 'RYDE-2026-1003', 'test@gmail.com', 6, '2026-12-24', '2026-12-28', 'Goa', 'Self-Drive', 4, 16796, 800, 6000, 'Pay at Pickup', 'Pay at Pickup', NULL, 'North & South Goa Christmas holiday trip, Dabolim Airport delivery.', 0, '2026-12-03 09:25:00');

-- --------------------------------------------------------
-- Table structure for table `tblpaymentsettings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblpaymentsettings`;
CREATE TABLE `tblpaymentsettings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UpiId` varchar(120) DEFAULT '',
  `PayeeName` varchar(120) DEFAULT 'Ryde India',
  `RazorpayKeyId` varchar(120) DEFAULT '',
  `RazorpayKeySecret` varchar(120) DEFAULT '',
  `EnableUpi` tinyint(1) DEFAULT 1,
  `EnableRazorpay` tinyint(1) DEFAULT 0,
  `EnablePayAtPickup` tinyint(1) DEFAULT 1,
  `UpdationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblpaymentsettings` (`id`, `UpiId`, `PayeeName`, `RazorpayKeyId`, `RazorpayKeySecret`, `EnableUpi`, `EnableRazorpay`, `EnablePayAtPickup`) VALUES
(1, '', 'Ryde India', '', '', 1, 0, 1);

-- --------------------------------------------------------
-- Table structure for table `tblcontactusinfo`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblcontactusinfo`;
CREATE TABLE `tblcontactusinfo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Address` tinytext,
  `EmailId` varchar(255) DEFAULT NULL,
  `ContactNo` char(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblcontactusinfo` (`id`, `Address`, `EmailId`, `ContactNo`) VALUES
(1, 'Haldwani, Uttarakhand, India', 'mohitmbhatt22@gmail.com', '+91 9458162649');

-- --------------------------------------------------------
-- Table structure for table `tblcontactusquery`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblcontactusquery`;
CREATE TABLE `tblcontactusquery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `EmailId` varchar(120) DEFAULT NULL,
  `ContactNumber` char(15) DEFAULT NULL,
  `Message` longtext,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblcontactusquery` (`id`, `name`, `EmailId`, `ContactNumber`, `Message`, `PostingDate`, `status`) VALUES
(1, 'Vikramaditya Rao', 'vikram.rao@example.in', '9845012345', 'Looking for a 10-day corporate booking of 2 Toyota Innova Hycross vehicles in Bengaluru with chauffeur service.', '2026-11-29 10:03:07', 1);

-- --------------------------------------------------------
-- Table structure for table `tblpages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblpages`;
CREATE TABLE `tblpages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `PageName` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT '',
  `detail` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblpages` (`id`, `PageName`, `type`, `detail`) VALUES
(1, 'Terms and Conditions', 'terms', '<div class="ryde-legal-doc"><h4>1. Eligibility &amp; KYC Verification</h4><p>All self-drive renters must be at least <strong>21 years of age</strong> and hold a valid, original Indian Driving License (LMV) issued under the Motor Vehicles Act, 1988, along with a government-issued photo ID (Aadhaar / Passport). International visitors must carry a valid International Driving Permit (IDP) and Passport.</p><h4>2. Pricing, GST &amp; Security Deposit</h4><p>All listed daily tariffs are in Indian Rupees (₹) and exclude 5% GST unless specified. A refundable security deposit (₹2,500 to ₹10,000 depending on vehicle segment) is collected at pickup via UPI/Card and refunded automatically within 24 hours of vehicle inspection.</p><h4>3. Kilometre Allowance, FASTag &amp; Fuel Policy</h4><p>Each rental includes 250–300 free km/day depending on the vehicle class. Extra kilometres are billed transparently at ₹9–₹24/km. All Ryde India vehicles come pre-installed with active FASTag; highway tolls are settled at actuals upon trip completion. Vehicles are delivered with a full tank and must be returned at the same fuel level (EVs above 80% SoC).</p><h4>4. Speed Limit &amp; Safety Compliance</h4><p>In compliance with MoRTH commercial rental norms and GPS telemetry safety, maximum speed is capped at <strong>80–100 km/h</strong> depending on state highway regulations. Smoking, carrying hazardous goods, and commercial sub-letting are strictly prohibited.</p></div>'),
(2, 'Privacy Policy', 'privacy', '<div class="ryde-legal-doc"><h4>1. Data We Collect</h4><p>Ryde India Mobility Pvt. Ltd. collects your name, mobile number, email address, city, and Driving License / KYC verification details solely to process vehicle reservations, verify eligibility, and comply with regional RTO regulations.</p><h4>2. Telemetry &amp; Security</h4><p>Our fleet vehicles use encrypted GPS telematics for anti-theft protection, roadside assistance dispatch, and SOS emergency response. We never sell or rent customer contact data to third-party advertisers.</p><h4>3. Account &amp; Data Rights</h4><p>You may update your profile details or request deletion of your stored KYC records anytime by writing to <strong>privacy@rydeindia.in</strong>.</p></div>'),
(3, 'About Us', 'aboutus', '<div class="ryde-legal-doc"><h4>Driving India Forward — Transparent, Reliable, Everywhere</h4><p><strong>Ryde India</strong> is a modern self-drive and chauffeur-driven car rental platform operating across 10 major Indian cities — Bengaluru, Mumbai, Delhi NCR, Hyderabad, Pune, Chennai, Goa, Jaipur, Chandigarh, and Kochi.</p><p>Whether you need a nimble <strong>Maruti Suzuki Swift</strong> for city errands, a zero-emission <strong>Tata Nexon EV</strong> for silent commutes, a rugged <strong>Mahindra Thar 4x4</strong> for coastal Goa getaways, or a flagship <strong>Toyota Innova Hycross</strong> for family weddings, every car in our fleet undergoes a 40-point mechanical &amp; hygiene inspection before handover.</p><ul><li>100% transparent INR (₹) pricing with itemized GST invoices</li><li>Active FASTag &amp; 24x7 Pan-India Roadside Assistance included</li><li>Zero hidden cancellation fees up to 24 hours prior to pickup</li><li>Instant UPI / Card refundable security deposit</li></ul></div>'),
(11, 'Frequently Asked Questions', 'faqs', '<div class="ryde-legal-doc"><h4>What documents do I need to rent a self-drive car?</h4><p>You need an original valid Indian Driving License (LMV) and an Aadhaar Card / Passport for instant digital KYC verification at pickup.</p><h4>Is FASTag included in Ryde India cars?</h4><p>Yes! Every car comes with an active FASTag pre-installed. Highway toll deductions are billed transparently at actuals in your final trip settlement.</p><h4>Are there weekly or long-trip discounts?</h4><p>Yes — bookings of <strong>7 to 14 days automatically receive 10% off</strong> the base rental tariff, and <strong>15+ days receive 15% off</strong>!</p><h4>Can I book a car with a professional driver?</h4><p>Yes, simply select <strong>Chauffeur-Driven</strong> on any vehicle booking form for a flat ₹800/day driver allowance — with <strong>zero security deposit</strong> required.</p><h4>How soon is my security deposit refunded?</h4><p>Refundable security deposits are processed back to your UPI / bank source within 24 hours of vehicle drop-off inspection.</p></div>'),
(12, 'MIT Software License', 'license', '<div class="ryde-legal-doc"><h4>MIT License</h4><p><strong>Copyright &copy; 2026 Mohit Manik Bhatt</strong></p><p>Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the &ldquo;Software&rdquo;), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:</p><p>The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.</p><p>THE SOFTWARE IS PROVIDED &ldquo;AS IS&rdquo;, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.</p></div>');

-- --------------------------------------------------------
-- Table structure for table `tblsubscribers`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tblsubscribers`;
CREATE TABLE `tblsubscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `SubscriberEmail` varchar(120) DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblsubscribers` (`id`, `SubscriberEmail`, `PostingDate`) VALUES
(1, 'aarav.sharma@example.in', '2026-11-20 16:35:32'),
(2, 'meera.kapoor@example.in', '2026-11-25 10:12:00');

-- --------------------------------------------------------
-- Table structure for table `tbltestimonial`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbltestimonial`;
CREATE TABLE `tbltestimonial` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UserEmail` varchar(100) NOT NULL,
  `Testimonial` mediumtext NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbltestimonial` (`id`, `UserEmail`, `Testimonial`, `PostingDate`, `status`) VALUES
(1, 'test@gmail.com', 'Rented the Tata Nexon EV from Indiranagar for a Bengaluru-Mysuru-Coorg trip. Spotless car, active FASTag, and zero range anxiety. Deposit was refunded via UPI within 6 hours!', '2026-11-18 07:44:31', 1),
(2, 'priya.nair@rydeindia.in', 'Booked the Honda City e:HEV with chauffeur for a Mumbai-Pune corporate visit. Punctual driver, transparent ₹ GST invoice, and great mileage.', '2026-11-22 09:46:05', 1),
(3, 'rohan.deshmukh@rydeindia.in', 'Took the Mahindra XUV700 AX7L from Delhi NCR to Jaipur for a family wedding. 7 adults travelled comfortably and the 10% weekly discount saved us plenty.', '2026-11-27 14:15:00', 1),
(4, 'ananya.iyer@rydeindia.in', 'Super smooth pickup process and genuine Indian pricing without surprise hidden add-ons. Ryde India is my go-to for airport rentals.', '2026-12-01 12:10:00', 1);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
