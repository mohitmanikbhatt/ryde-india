<?php
/**
 * Shared helpers for Ryde India Car Rental Portal.
 */

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatINR')) {
    /**
     * Format a numeric amount using Indian Rupee grouping (e.g., 1,25,000).
     */
    function formatINR($amount, $withSymbol = true)
    {
        $num = (int)round((float)$amount);
        $negative = $num < 0;
        $num = abs($num);
        $str = (string)$num;
        if (strlen($str) > 3) {
            $lastThree = substr($str, -3);
            $restUnits = substr($str, 0, -3);
            $restUnits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $restUnits);
            $formatted = $restUnits . ',' . $lastThree;
        } else {
            $formatted = $str;
        }
        return ($negative ? '-' : '') . ($withSymbol ? '₹' : '') . $formatted;
    }
}

if (!function_exists('indianCities')) {
    function indianCities()
    {
        return array(
            'Bengaluru',
            'Mumbai',
            'Delhi NCR',
            'Hyderabad',
            'Pune',
            'Chennai',
            'Goa',
            'Jaipur',
            'Chandigarh',
            'Kochi'
        );
    }
}

if (!function_exists('vehicleBodyTypes')) {
    function vehicleBodyTypes()
    {
        return array('Hatchback', 'Sedan', 'SUV', 'MPV', 'Electric');
    }
}

if (!function_exists('vehicleTransmissions')) {
    function vehicleTransmissions()
    {
        return array('Manual', 'Automatic', 'AMT', 'CVT', 'e-CVT', 'DCT');
    }
}

if (!function_exists('parseDateSafe')) {
    /**
     * Parses Y-m-d or d/m/Y dates into DateTimeImmutable or returns null.
     */
    function parseDateSafe($dateStr)
    {
        $dateStr = trim((string)$dateStr);
        if ($dateStr === '') {
            return null;
        }
        foreach (array('Y-m-d', 'd/m/Y', 'd-m-Y') as $fmt) {
            $dt = DateTimeImmutable::createFromFormat('!' . $fmt, $dateStr);
            if ($dt && $dt->format($fmt) === $dateStr) {
                return $dt;
            }
        }
        return null;
    }
}

if (!function_exists('calculateBookingFare')) {
    /**
     * Computes itemized Indian car rental fare including duration discounts & 5% GST.
     */
    function calculateBookingFare($dailyRate, $days, $rentalType = 'Self-Drive', $securityDeposit = 3000)
    {
        $days = max(1, (int)$days);
        $dailyRate = max(0, (int)$dailyRate);
        $baseAmount = $dailyRate * $days;

        $discountRate = 0;
        if ($days >= 15) {
            $discountRate = 0.15;
        } elseif ($days >= 7) {
            $discountRate = 0.10;
        }
        $discountAmount = (int)round($baseAmount * $discountRate);

        $chauffeurFee = ($rentalType === 'Chauffeur-Driven') ? (800 * $days) : 0;
        $subtotal = ($baseAmount - $discountAmount) + $chauffeurFee;
        $gstAmount = (int)round($subtotal * 0.05); // 5% GST on motor cab / self-drive rental
        $totalAmount = $subtotal + $gstAmount;
        $deposit = ($rentalType === 'Chauffeur-Driven') ? 0 : max(0, (int)$securityDeposit);

        return array(
            'days' => $days,
            'daily_rate' => $dailyRate,
            'base_amount' => $baseAmount,
            'discount_rate' => (int)($discountRate * 100),
            'discount_amount' => $discountAmount,
            'chauffeur_fee' => $chauffeurFee,
            'subtotal' => $subtotal,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
            'security_deposit' => $deposit,
        );
    }
}

if (!function_exists('verifyPasswordAndUpgrade')) {
    /**
     * Supports modern password_hash() and legacy MD5 hashes, upgrading MD5 on login.
     */
    function verifyPasswordAndUpgrade(PDO $dbh, $table, $idCol, $idVal, $plainPassword, $storedHash)
    {
        if (password_verify($plainPassword, $storedHash)) {
            if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
                $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
                $stmt = $dbh->prepare("UPDATE {$table} SET Password = :pwd WHERE {$idCol} = :id");
                $stmt->execute(array(':pwd' => $newHash, ':id' => $idVal));
            }
            return true;
        }

        if (strlen($storedHash) === 32 && ctype_xdigit($storedHash) && hash_equals(strtolower($storedHash), md5($plainPassword))) {
            $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
            $stmt = $dbh->prepare("UPDATE {$table} SET Password = :pwd WHERE {$idCol} = :id");
            $stmt->execute(array(':pwd' => $newHash, ':id' => $idVal));
            return true;
        }

        return false;
    }
}

if (!function_exists('csrfToken')) {
    function csrfToken()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
            }
            return $_SESSION['csrf_token'];
        }
        return '';
    }
}

if (!function_exists('verifyCsrf')) {
    function verifyCsrf($token)
    {
        if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('splitSqlStatements')) {
    /**
     * Quote-aware SQL statement splitter for safe first-boot seeding.
     */
    function splitSqlStatements($sql)
    {
        $statements = array();
        $buffer = '';
        $inSingle = false;
        $inDouble = false;
        $len = strlen($sql);

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            $prev = $i > 0 ? $sql[$i - 1] : '';

            // Skip single-line -- comments when outside quotes
            if (!$inSingle && !$inDouble && $ch === '-' && $i + 1 < $len && $sql[$i + 1] === '-') {
                $nl = strpos($sql, "\n", $i);
                if ($nl === false) {
                    break;
                }
                $i = $nl;
                continue;
            }

            if ($ch === "'" && !$inDouble && $prev !== '\\') {
                $inSingle = !$inSingle;
            } elseif ($ch === '"' && !$inSingle && $prev !== '\\') {
                $inDouble = !$inDouble;
            }

            if ($ch === ';' && !$inSingle && !$inDouble) {
                $trimmed = trim($buffer);
                if ($trimmed !== '' && strpos($trimmed, '/*!') !== 0) {
                    $statements[] = $trimmed;
                }
                $buffer = '';
            } else {
                $buffer .= $ch;
            }
        }

        $tail = trim($buffer);
        if ($tail !== '' && strpos($tail, '/*!') !== 0) {
            $statements[] = $tail;
        }
        return $statements;
    }
}

if (!function_exists('ensureRydeSchema')) {
    /**
     * Safely initializes empty cloud DBs and upgrades legacy carrental tables.
     */
    function ensureRydeSchema(PDO $dbh)
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $tblCheck = $dbh->query("SHOW TABLES LIKE 'tblvehicles'");
            if ($tblCheck && $tblCheck->rowCount() === 0) {
                $sqlFile = __DIR__ . '/../sqlfile/carrental.sql';
                if (is_file($sqlFile)) {
                    $rawSql = file_get_contents($sqlFile);
                    foreach (splitSqlStatements($rawSql) as $stmtSql) {
                        $dbh->exec($stmtSql);
                    }
                }
                return;
            }

            $colCheck = $dbh->query("SHOW COLUMNS FROM tblvehicles LIKE 'BodyType'");
            if ($colCheck && $colCheck->rowCount() === 0) {
                $dbh->exec("ALTER TABLE tblvehicles
                    ADD COLUMN BodyType varchar(50) DEFAULT 'SUV' AFTER SeatingCapacity,
                    ADD COLUMN Transmission varchar(30) DEFAULT 'Manual' AFTER BodyType,
                    ADD COLUMN Mileage varchar(40) DEFAULT '18.0 km/l' AFTER Transmission,
                    ADD COLUMN City varchar(80) DEFAULT 'Bengaluru' AFTER Mileage,
                    ADD COLUMN SecurityDeposit int(11) DEFAULT 3000 AFTER City,
                    ADD COLUMN FreeKmsPerDay int(11) DEFAULT 250 AFTER SecurityDeposit,
                    ADD COLUMN ExtraKmRate int(11) DEFAULT 12 AFTER FreeKmsPerDay,
                    ADD COLUMN RegistrationNo varchar(30) DEFAULT NULL AFTER ExtraKmRate,
                    ADD COLUMN IsFeatured tinyint(1) DEFAULT 0 AFTER RegistrationNo");
            }

            $bookingCheck = $dbh->query("SHOW COLUMNS FROM tblbooking LIKE 'BookingNumber'");
            if ($bookingCheck && $bookingCheck->rowCount() === 0) {
                $dbh->exec("ALTER TABLE tblbooking
                    ADD COLUMN BookingNumber varchar(30) DEFAULT NULL AFTER id,
                    ADD COLUMN PickupLocation varchar(120) DEFAULT 'Bengaluru' AFTER ToDate,
                    ADD COLUMN RentalType varchar(30) DEFAULT 'Self-Drive' AFTER PickupLocation,
                    ADD COLUMN TotalDays int(11) DEFAULT 1 AFTER RentalType,
                    ADD COLUMN TotalAmount int(11) DEFAULT 0 AFTER TotalDays,
                    ADD COLUMN GSTAmount int(11) DEFAULT 0 AFTER TotalAmount,
                    ADD COLUMN SecurityDeposit int(11) DEFAULT 0 AFTER GSTAmount,
                    ADD COLUMN PaymentStatus varchar(40) DEFAULT 'Pay at Pickup' AFTER SecurityDeposit");
            }

            $payColCheck = $dbh->query("SHOW COLUMNS FROM tblbooking LIKE 'PaymentRef'");
            if ($payColCheck && $payColCheck->rowCount() === 0) {
                $dbh->exec("ALTER TABLE tblbooking
                    ADD COLUMN PaymentMethod varchar(40) DEFAULT 'Pay at Pickup' AFTER PaymentStatus,
                    ADD COLUMN PaymentRef varchar(120) DEFAULT NULL AFTER PaymentMethod");
            }

            $dbh->exec("CREATE TABLE IF NOT EXISTS tblpaymentsettings (
                id int(11) NOT NULL AUTO_INCREMENT,
                UpiId varchar(120) DEFAULT '',
                PayeeName varchar(120) DEFAULT 'Ryde India',
                RazorpayKeyId varchar(120) DEFAULT '',
                RazorpayKeySecret varchar(120) DEFAULT '',
                EnableUpi tinyint(1) DEFAULT 1,
                EnableRazorpay tinyint(1) DEFAULT 0,
                EnablePayAtPickup tinyint(1) DEFAULT 1,
                UpdationDate timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $psCount = (int)$dbh->query("SELECT COUNT(*) FROM tblpaymentsettings")->fetchColumn();
            if ($psCount === 0) {
                $dbh->exec("INSERT INTO tblpaymentsettings (id, UpiId, PayeeName, RazorpayKeyId, RazorpayKeySecret, EnableUpi, EnableRazorpay, EnablePayAtPickup)
                    VALUES (1, '', 'Ryde India', '', '', 1, 0, 1)");
            }

            $userCheck = $dbh->query("SHOW COLUMNS FROM tblusers LIKE 'DrivingLicenseNo'");
            if ($userCheck && $userCheck->rowCount() === 0) {
                $dbh->exec("ALTER TABLE tblusers
                    ADD COLUMN DrivingLicenseNo varchar(40) DEFAULT NULL AFTER Country,
                    ADD COLUMN State varchar(80) DEFAULT NULL AFTER City");
            }

            // Replace legacy placeholder contact row with owner contact info once
            $dbh->exec("UPDATE tblcontactusinfo
                SET Address = 'Haldwani, Uttarakhand, India',
                    EmailId = 'mohitmbhatt22@gmail.com',
                    ContactNo = '+91 9458162649'
                WHERE EmailId IN ('support@rydeindia.in', 'test@test.com', 'info@example.com')");

            // Upgrade license page from MIT to All Rights Reserved if previously seeded
            $dbh->exec("UPDATE tblpages
                SET PageName = 'Copyright & License',
                    detail = '<div class=\"ryde-legal-doc\"><h4>All Rights Reserved &mdash; Proprietary Notice</h4><p><strong>Copyright &copy; 2026 Mohit Manik Bhatt. All Rights Reserved.</strong></p><p>This website and its source code are made publicly visible strictly for portfolio review and authorized customer use.</p><p>No permission is granted to copy, reproduce, modify, redistribute, deploy, or sell any part of this software, its design, or its assets without prior written consent from <strong>Mohit Manik Bhatt</strong>.</p></div>'
                WHERE type = 'license' AND PageName = 'MIT Software License'");
        } catch (Exception $ex) {
            // Silently ignore if tables don't exist yet before SQL import
        }
    }
}

if (!function_exists('getPaymentSettings')) {
    function getPaymentSettings(PDO $dbh)
    {
        try {
            $stmt = $dbh->query("SELECT * FROM tblpaymentsettings WHERE id = 1 LIMIT 1");
            $row = $stmt ? $stmt->fetch(PDO::FETCH_OBJ) : null;
            if ($row) {
                return $row;
            }
        } catch (Exception $ex) {
        }
        return (object) array(
            'UpiId' => '',
            'PayeeName' => 'Ryde India',
            'RazorpayKeyId' => '',
            'RazorpayKeySecret' => '',
            'EnableUpi' => 1,
            'EnableRazorpay' => 0,
            'EnablePayAtPickup' => 1,
        );
    }
}

if (!function_exists('getVehicleImagePath')) {
    function getVehicleImagePath($filename, $prefix = 'admin/img/vehicleimages/')
    {
        $filename = trim((string)$filename);
        if ($filename === '') {
            return 'assets/images/car_755x430.png';
        }
        return $prefix . $filename;
    }
}
