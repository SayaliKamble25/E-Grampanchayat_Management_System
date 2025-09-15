# ग्रामपंचायत व्यवस्थापन सिस्टम

## 📋 विवरण
हे एक पूर्ण ग्रामपंचायत व्यवस्थापन सिस्टम आहे जे PHP, MySQL आणि Bootstrap वापरून बनवले गेले आहे. या सिस्टमद्वारे ग्रामपंचायतीचे प्रशासक कुटुंबांची नोंदणी, घरपट्टी आणि पाणीपट्टी व्यवस्थापन करू शकतात.

## 🚀 वैशिष्ट्ये

### प्रशासक पॅनल:
- 🔐 सुरक्षित लॉगिन सिस्टम
- 📊 डॅशबोर्ड सह आकडेवारी
- 👨‍👩‍👧‍👦 कुटुंब व्यवस्थापन (CRUD)
- 🏠 घरपट्टी व्यवस्थापन
- 💧 पाणीपट्टी व्यवस्थापन
- 📈 अहवाल आणि निर्यात
- 🎨 पूर्ण मराठी UI

### तांत्रिक वैशिष्ट्ये:
- 📱 Responsive Bootstrap UI
- 🛡️ SQL Injection संरक्षण
- 📊 Excel निर्यात सुविधा
- 🖨️ प्रिंट सुविधा
- 🗄️ UTF-8 डेटाबेस सपोर्ट

## 💻 सिस्टम आवश्यकता

- **PHP**: 7.4+ (PDO extension आवश्यक)
- **MySQL**: 5.7+
- **Apache/Nginx**: Web server
- **XAMPP/WAMP**: स्थानिक विकास साठी

## 🛠️ स्थापना सूचना

### 1. XAMPP/WAMP मध्ये सेटअप:

1. **XAMPP Control Panel** उघडा आणि **Apache** व **MySQL** सुरू करा
2. हा folder `C:\xampp\htdocs\` मध्ये copy करा
3. Folder चे नाव `grampanchayat` ठेवा

### 2. डेटाबेस सेटअप:

1. **phpMyAdmin** उघडा (http://localhost/phpmyadmin)
2. `sql/database_setup.sql` file run करा
3. Database `grampanchayat_db` तयार होईल

### 3. Configuration:

**config/database.php** मध्ये database settings check करा:
```php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // XAMPP मध्ये password blank असते
define('DB_NAME', 'grampanchayat_db');
```

## 🎯 वापर सूचना

### Login करा:
- **URL**: http://localhost/grampanchayat/admin/login.php
- **Username**: admin
- **Password**: Admin@123

### मुख्य कार्यप्रवाह:
1. **कुटुंबे जोडा**: कुटुंब व्यवस्थापन मध्ये नवीन कुटुंबे नोंदवा
2. **कर तयार करा**: वर्षानुसार घरपट्टी आणि पाणीपट्टी generate करा
3. **कर भरणा**: कुटुंबवार कर भरल्याची नोंद करा
4. **अहवाल पहा**: संपूर्ण आकडेवारी आणि अहवाल तयार करा

## 📁 फाइल स्ट्रक्चर

```
grampanchayat/
├── config/
│   └── database.php          # डेटाबेस configuration
├── includes/
│   ├── functions.php         # मुख्य PHP classes
│   ├── header.php           # HTML header
│   └── footer.php           # HTML footer
├── admin/
│   ├── login.php            # Login page
│   ├── dashboard.php        # Dashboard
│   ├── families.php         # कुटुंब व्यवस्थापन
│   ├── house_tax.php        # घरपट्टी व्यवस्थापन
│   ├── water_tax.php        # पाणीपट्टी व्यवस्थापन
│   ├── reports.php          # अहवाल
│   ├── logout.php           # Logout
│   ├── pay_tax.php          # AJAX tax payment
│   ├── generate_taxes.php   # AJAX tax generation
│   └── view_family.php      # कुटुंब details
├── sql/
│   └── database_setup.sql   # Database schema
├── index.php                # Main redirect
└── README.md                # या file
```

## 🗄️ डेटाबेस स्कीमा

### Tables:
1. **admin_users** - Admin user accounts
2. **families** - कुटुंब माहिती
3. **taxes** - कर नोंदी (घरपट्टी/पाणीपट्टी)
4. **payment_history** - Payment tracking
5. **tax_rates** - कर दर configuration
6. **system_settings** - सिस्टम settings

### Sample Data:
- Default admin user: admin/Admin@123
- 3 sample families
- Tax rates for 2023-2024

## 🔧 Customization

### कर दर बदलणे:
`tax_rates` table मध्ये नवीन दर add करा किंवा `includes/functions.php` मध्ये default amounts बदला.

### UI बदलणे:
`includes/header.php` मध्ये CSS आणि Bootstrap classes edit करा.

### नवीन fields जोडणे:
Database schema modify करा आणि corresponding PHP forms update करा.

## 📊 Features Checklist

- ✅ Admin Authentication
- ✅ Dashboard सह Statistics
- ✅ कुटुंब CRUD Operations
- ✅ Tax Generation & Management
- ✅ Payment Tracking
- ✅ Reports & Export
- ✅ Responsive UI
- ✅ Marathi Language Support
- ✅ Print Functionality
- ✅ Excel Export
- ✅ SQL Injection Protection

## 🛡️ Security Features

- Password hashing (MD5)
- SQL injection protection (PDO prepared statements)
- Session management
- Input validation
- XSS protection

## 📞 Support

या system साठी कोणतेही प्रश्न असल्यास:
- Database issues: phpMyAdmin मध्ये check करा
- PHP errors: error logs पहा
- UI issues: Browser console check करा

## 📝 License

हे project educational purposes साठी तयार केले गेले आहे. ते freely वापरा आणि modify करा.

---

**Developer**: AI Assistant
**Version**: 1.0
**Date**: <?php echo date('Y-m-d'); ?>