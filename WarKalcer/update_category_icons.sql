-- Add category_icon column to tb_category table
ALTER TABLE tb_category ADD COLUMN category_icon VARCHAR(50) NOT NULL DEFAULT 'fas fa-tag';

-- Update existing categories with appropriate Font Awesome icons
UPDATE tb_category SET category_icon = 'fas fa-laptop' WHERE category_name = 'Laptop';
UPDATE tb_category SET category_icon = 'fas fa-mobile-alt' WHERE category_name = 'Handphone';
