-- Create DB and tables
CREATE DATABASE IF NOT EXISTS shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT '',
  discount_percent TINYINT DEFAULT 0,
  category VARCHAR(50) NOT NULL DEFAULT 'other',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name,slug,description,price,image,discount_percent,category) VALUES
-- Laptops
("Laptop X Pro 15","laptop-x-pro-15","Laptop hiệu năng cao, CPU i7, RAM 16GB, SSD 512GB",23990000,"assets/images/laptops/laptop1.jpg",10,"laptop"),
("Laptop SlimBook 14","laptop-slimbook-14","Mỏng nhẹ, pin 10 giờ",15990000,"assets/images/laptops/laptop2.jpg",5,"laptop"),
("Laptop WorkMate 17","laptop-workmate-17","Laptop màn 17, cho công việc nặng",29990000,"assets/images/laptops/laptop3.jpg",10,"laptop"),
("MacBook Air M2","macbook-air-m2","Apple M2, RAM 8GB, SSD 256GB",29990000,"assets/images/laptops/laptop4.jpg",0,"laptop"),
("Laptop Gaming MSI","laptop-gaming-msi","RTX 4060, i7 13700H, RAM 16GB",35990000,"assets/images/laptops/laptop5.jpg",15,"laptop"),
("Laptop Asus TUF","laptop-asus-tuf","RTX 3050Ti, i5 12500H, RAM 8GB",22990000,"assets/images/laptops/laptop6.jpg",8,"laptop"),
("Laptop Dell XPS 13","laptop-dell-xps","i7 1260P, RAM 16GB, OLED",34990000,"assets/images/laptops/laptop7.jpg",12,"laptop"),
("Laptop HP Pavilion","laptop-hp-pavilion","i5 1240P, RAM 8GB, SSD 512GB",16990000,"assets/images/laptops/laptop8.jpg",5,"laptop"),
("Laptop Lenovo Legion","laptop-lenovo-legion","RTX 4070, AMD R7, RAM 16GB",39990000,"assets/images/laptops/laptop9.jpg",10,"laptop"),
("MacBook Pro 16","macbook-pro-16","M2 Max, RAM 32GB, SSD 1TB",69990000,"assets/images/laptops/laptop10.jpg",0,"laptop"),

-- PC Gaming và Workstation
("PC Gaming Fury","pc-gaming-fury","RTX 4060, Ryzen 5 7600X",28990000,"assets/images/pc/pc1.jpg",15,"pc"),
("PC Workstation Pro","pc-workstation-pro","RTX 4080, i9 13900K",55990000,"assets/images/pc/pc2.jpg",10,"pc"),
("PC Gaming Elite","pc-gaming-elite","RTX 4070Ti, i7 13700K",45990000,"assets/images/pc/pc3.jpg",12,"pc"),
("PC Creator Plus","pc-creator-plus","RTX 4090, R9 7950X",89990000,"assets/images/pc/pc4.jpg",5,"pc"),
("PC Office Pro","pc-office-pro","i5 13400, RAM 16GB",15990000,"assets/images/pc/pc5.jpg",0,"pc"),
("PC Gaming Basic","pc-gaming-basic","RTX 3060, i5 12400F",19990000,"assets/images/pc/pc6.jpg",8,"pc"),
("PC Streaming","pc-streaming","RTX 4060Ti, R7 7700X",35990000,"assets/images/pc/pc7.jpg",10,"pc"),
("PC Mini ITX","pc-mini-itx","i7 13700, RTX 3070",32990000,"assets/images/pc/pc8.jpg",15,"pc"),
("PC AMD Build","pc-amd-build","RX 7900 XT, R9 7900X",59990000,"assets/images/pc/pc9.jpg",8,"pc"),
("PC Budget Gaming","pc-budget-gaming","RTX 3050, i3 12100F",15990000,"assets/images/pc/pc10.jpg",20,"pc"),

-- Màn hình
("Màn hình UltraView 27","man-hinh-ultraview-27","27 inch IPS, 144Hz, 2K",4990000,"assets/images/monitors/monitor1.jpg",0,"monitor"),
("Màn hình 24 IPS","man-hinh-24-ips","24 inch IPS, 75Hz, FHD",2990000,"assets/images/monitors/monitor2.jpg",0,"monitor"),
("Màn hình Gaming 32","man-hinh-gaming-32","32 inch VA, 165Hz, 2K",8990000,"assets/images/monitors/monitor3.jpg",15,"monitor"),
("Màn hình Dell 4K","man-hinh-dell-4k","27 inch IPS, 60Hz, 4K",9990000,"assets/images/monitors/monitor4.jpg",10,"monitor"),
("Màn hình Ultrawide","man-hinh-ultrawide","34 inch IPS, 144Hz, UWQHD",12990000,"assets/images/monitors/monitor5.jpg",5,"monitor"),
("Màn hình Samsung","man-hinh-samsung","28 inch IPS, 4K, HDR",11990000,"assets/images/monitors/monitor6.jpg",12,"monitor"),
("Màn hình LG Gaming","man-hinh-lg-gaming","27 inch IPS, 240Hz, FHD",7990000,"assets/images/monitors/monitor7.jpg",8,"monitor"),
("Màn hình ASUS TUF","man-hinh-asus-tuf","27 inch VA, 170Hz, 2K",6990000,"assets/images/monitors/monitor8.jpg",15,"monitor"),
("Màn hình MSI Curved","man-hinh-msi-curved","32 inch VA, 144Hz, 2K Cong",9990000,"assets/images/monitors/monitor9.jpg",10,"monitor"),
("Màn hình Viewsonic","man-hinh-viewsonic","24 inch IPS, 100Hz, FHD",3990000,"assets/images/monitors/monitor10.jpg",5,"monitor"),

-- Phụ kiện
("Bàn phím Rainbow","ban-phim-rainbow","Bàn phím cơ RGB, Blue Switch",890000,"assets/images/accessories/acc1.jpg",0,"accessory"),
("Chuột Pro X","chuot-pro-x","Chuột gaming 20000 DPI",490000,"assets/images/accessories/acc2.jpg",25,"accessory"),
("Tai nghe Beat","tai-nghe-beat","Tai nghe gaming 7.1",650000,"assets/images/accessories/acc3.jpg",30,"accessory"),
("RAM 32GB RGB","ram-32gb-rgb","RAM DDR4 3600MHz RGB",2490000,"assets/images/accessories/acc4.jpg",15,"accessory"),
("SSD NVMe 2TB","ssd-nvme-2tb","SSD PCIe Gen4 2TB",3990000,"assets/images/accessories/acc5.jpg",10,"accessory"),
("Nguồn 850W Gold","nguon-850w-gold","Nguồn 850W 80 Plus Gold",2990000,"assets/images/accessories/acc6.jpg",5,"accessory"),
("Case RGB ATX","case-rgb-atx","Case ATX, 4 Fan RGB",1990000,"assets/images/accessories/acc7.jpg",20,"accessory"),
("Tản nhiệt CPU","tan-nhiet-cpu","Tản nhiệt nước 240mm",2490000,"assets/images/accessories/acc8.jpg",8,"accessory"),
("Webcam 4K","webcam-4k","Webcam 4K 60FPS",1990000,"assets/images/accessories/acc9.jpg",12,"accessory"),
("Lót chuột RGB","lot-chuot-rgb","Lót chuột LED RGB XL",490000,"assets/images/accessories/acc10.jpg",15,"accessory");
