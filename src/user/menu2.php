
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 25%, #f1f3f4 50%, #e9ecef 75%, #f8f9fa 100%);
    min-height: 100vh;
    padding-top: 90px;
    line-height: 1.6;
    color: #343a40;
}

/* Fixed Header Styles */
.header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: linear-gradient(90deg, #ffffff 0%, #f8f9fa 30%, #ffffff 70%, #f1f3f4 100%);
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.12);
    z-index: 1001;
    border-bottom: 3px solid transparent;
    border-image: linear-gradient(90deg, #28a745, #007bff, #28a745) 1;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.header-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
}

/* Logo Section */
.logo-section {
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
}

.logo-section img {
    width: 200px;
    height: 50px;
    border-radius: 3px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.logo-section img:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

.logo-section::after {
    content: "matinuchunjoy";
    font-size: 28px;
    font-weight: 700;
    background: linear-gradient(45deg, #28a745, #007bff, #17a2b8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-left: 10px;
    
}

/* Navigation Links */
.nav-links {
 
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.nav-links a {
     
    padding: 12px 22px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    font-size: 14px;
    text-transform: capitalize;
    border: 2px solid transparent;
    backdrop-filter: blur(5px);
    min-width: 120px;
    text-align: center;
}

/* Alternating Button Colors for Navigation */
.nav-links a:nth-child(odd) {
    color:black;
   background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.nav-links a:nth-child(even) {
    color:black;
    background: linear-gradient(135deg,rgb(51, 183, 75) 0%,rgb(28, 255, 8) 100%);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.nav-links a:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    border-color: rgba(255, 255, 255, 0.3);
}

.nav-links a:active {
    transform: translateY(-1px);
}

/* Special styling for login/logout buttons */
.logout-btn,
.nav-links a[href*="login"],
.nav-links a[href*="logout"] {
   background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%); !important;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3) !important;
}

/* Main Content Area */
.main-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 25px;
}

/* Sub Navigation */
.sub-nav {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 50%, #f1f3f4 100%);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 35px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
}

.sub-nav::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #007bff, #17a2b8);
}

.sub-nav > div {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.sub-nav a {
    padding: 14px 28px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-size: 15px;
    position: relative;
    overflow: hidden;
    min-width: 140px;
    text-align: center;
    text-transform: capitalize;
}

/* Alternating colors for sub-navigation */
.sub-nav a:nth-child(1) {
    background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%);
    color:black;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
}

.sub-nav a:nth-child(2) {
   background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%);
    color:black;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
}

.sub-nav a:nth-child(3) {
    background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%);
    color:black;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);

}
.sub-nav a:nth-child(4) {
    background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100%);
    color:black;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);

}

.sub-nav a:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

/* Content Sections */
.content-section {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 15px;
    padding: 35px;
    margin-bottom: 25px;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
}

.content-section h1,
.content-section h2,
.content-section h3,
.content-section h4, {
    color: #343a40;
    margin-bottom: 20px;
    background: linear-gradient(45deg, #495057, #6c757d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Page Title */
.page-title {
    text-align: center;
    background: linear-gradient(135deg, #ffffff 0%, #f1f3f4 50%, #ffffff 100%);
    padding: 35px 25px;
    border-radius: 15px;
    margin-bottom: 35px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
}

.page-title::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #007bff, #17a2b8, #28a745);
}

.page-title h1 {
    font-size: 36px;
    font-weight: 700;
    color: #343a40;
    margin-bottom: 10px;
}

.page-title p {
    font-size: 16px;
    color: #6c757d;
    font-weight: 500;
}

/* Tables */
.table-container {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    margin: 20px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}

table th {
    background: linear-gradient(135deg,rgb(144, 255, 164) 0%,rgb(28, 255, 8) 100% );
    color: black;
    padding: 18px 15px;
    text-align: left;
    font-weight: 600;
    font-size: 16px;
}

table td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

table tbody tr:nth-child(odd) {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

table tbody tr:nth-child(even) {
    background: linear-gradient(135deg, #ffffff 0%, #f1f3f4 100%);
}

table tbody tr:hover {
    background: linear-gradient(135deg, #e3f2fd 0%, #f0f8ff 100%);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Buttons */
.btn {
    padding: 14px 28px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    color: white;
    font-size: 15px;
    position: relative;
    overflow: hidden;
    text-align: center;
    min-width: 140px;
    margin: 5px;
}

/* Alternating Button Colors */
.btn:nth-child(odd),
.action-buttons .btn:nth-child(odd) {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.btn:nth-child(even),
.action-buttons .btn:nth-child(even) {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.btn:active {
    transform: translateY(-1px);
}

/* Action Buttons Container */
.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 35px;
    flex-wrap: wrap;
}

/* Forms */
.form-container {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #495057;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    background: #ffffff;
}

/* Status Messages */
.status-passed {
    color: #28a745 !important;
    font-weight: 600;
}

.status-failed {
    color: #dc3545 !important;
    font-weight: 600;
}

.error-message {
    color: #dc3545;
    font-weight: bold;
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
    border: 1px solid #f5c6cb;
}

.success-message {
    color: #155724;
    font-weight: bold;
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
    border: 1px solid #c3e6cb;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .main-content,
    .header-content {
        max-width: 95%;
        padding-left: 20px;
        padding-right: 20px;
    }
}

@media (max-width: 768px) {
    body {
        padding-top: 140px;
    }
    
    .header-content {
        flex-direction: column;
        gap: 15px;
        padding: 15px;
    }
    
    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }
    
    .nav-links a {
        padding: 10px 16px;
        font-size: 13px;
        min-width: 100px;
    }
    
    .sub-nav > div {
        flex-direction: column;
        align-items: center;
    }
    
    .sub-nav a {
        width: 200px;
        margin-bottom: 10px;
    }
    
    .content-section {
        padding: 20px;
    }
    
    .page-title h1 {
        font-size: 28px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 250px;
    }
    
    table {
        font-size: 13px;
    }
    
    table th,
    table td {
        padding: 10px 8px;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 15px;
    }
    
    .page-title {
        padding: 25px 15px;
    }
    
    .page-title h1 {
        font-size: 24px;
    }
    
    .content-section {
        padding: 15px;
    }
    
    table {
        font-size: 12px;
    }
    
    table th,
    table td {
        padding: 8px 5px;
    }
    
    .nav-links a {
        padding: 8px 12px;
        font-size: 12px;
        min-width: 80px;
    }
    
    .sub-nav a {
        padding: 12px 20px;
        font-size: 14px;
        width: 180px;
    }
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


.content-section,
.page-title,
.sub-nav {
    animation: fadeIn 0.6s ease-out;
}

/* Loading Animation */
.loading {
    display: inline-block;
    width: 12px;
    height: 12px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
    margin-right: 8px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #28a745, #007bff);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #20c997, #0056b3);
}

/* Focus States for Accessibility */
.btn:focus,
.nav-links a:focus,
.sub-nav a:focus {
    outline: 3px solid rgba(0, 123, 255, 0.3);
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .header,
    .sub-nav,
    .action-buttons {
        display: none;
    }
    
    body {
        padding-top: 0;
        background: white;
    }
    
    .content-section {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
    </style>
</head>
<body>
    


<div class="header">
        <div class="header-content">
            <div class="logo-section">
                 <a href="index.php"><img src="css/img7.png" alt="Logo"></a>
            </div>
            <div class="nav-links">
                 <a href="index.php">Bosh Sahifa</a>
                <a href="maslalar.php">Masalalar</a>
                <a href="contest.php">Contest</a>
                <a href="natijalar.php">Natijalar</a>
                <a href="loginni_uzgartirish.php">parolni uzgartirish</a>
                <?
                    if(isset($_SESSION['rol'])){
                ?>
                <a href="../logout.php" class="logout-btn">Chiqish</a>
                <?
                    }
                    else{
                        ?>
                <a href="login.php">Kirish</a>
                        <?
                    }
                ?>
                            </div>
        </div>
    </div>

    <div class="main-content">
       
        
        <div class="sub-nav" >
            <div class="nav-links" >
                <a href="masala.php?id=<?= $_GET['id'] ?? '1' ?>">Masala</a>
                <a href="yuborish.php?id=<?= $_GET['id'] ?? '1' ?>">Yuborish</a>
                <a  href="shaxsiy_tarix.php?id=<?= $_GET['id'] ?? '1' ?>">Shaxsiy Statistika</a>
                <a href="statistika.php?id=<?= $_GET['id'] ?? '1' ?>">Statistika</a>
                
            </div>
        </div>  
        </body>
</html>