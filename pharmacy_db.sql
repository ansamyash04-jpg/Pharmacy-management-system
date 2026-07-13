-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS pharmacy_db;
USE pharmacy_db;

-- جدول الأدوية
CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL,
    expiry_date DATE,
    supplier VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إضافة بعض الأدوية الافتراضية
INSERT INTO medicines (name, description, category, quantity, price, expiry_date, supplier) VALUES
('باراسيتامول', 'مسكن للألم وخافض للحرارة', 'مسكنات', 100, 5.50, '2024-12-15', 'شركة الأدوية الوطنية'),
('أموكسيسيلين', 'مضاد حيوي لعلاج الالتهابات البكتيرية', 'مضادات حيوية', 50, 15.75, '2024-10-20', 'مختبرات الشفاء'),
('أوميبرازول', 'علاج لحموضة المعدة والقرحة', 'جهاز هضمي', 75, 22.00, '2025-03-30', 'شركة الصحة والدواء'),
('لوراتادين', 'مضاد للهستامين لعلاج الحساسية', 'مضادات الحساسية', 60, 12.25, '2024-08-15', 'الدواء المتقدم'),
('فيتامين سي', 'مكمل غذائي لتقوية المناعة', 'فيتامينات', 120, 30.00, '2025-01-10', 'المنتجات الطبيعية');