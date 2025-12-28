-- إضافة حقل طريقة الدفع لجدول الطلبات
ALTER TABLE orders 
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cash_on_delivery' AFTER status,
ADD COLUMN payment_status VARCHAR(50) DEFAULT 'pending' AFTER payment_method,
ADD COLUMN transaction_id VARCHAR(255) DEFAULT NULL AFTER payment_status;

-- تحديث الطلبات الموجودة
UPDATE orders SET payment_method = 'cash_on_delivery' WHERE payment_method IS NULL;


