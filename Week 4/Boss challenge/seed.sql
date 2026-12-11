USE car_service;

INSERT INTO branches (Name, Address, Phone, Hours) VALUES
('Vijay Nagar Branch', 'Scheme 54, Vijay Nagar, Indore', '0731-4000001', 'Mon-Sat 9:00-19:00'),
('Palasia Branch', 'AB Road, Palasia, Indore', '0731-4000002', 'Mon-Sat 9:00-19:00');

INSERT INTO services (Name, Description, Price) VALUES
('Basic Service', 'Oil, filter and general check-up', 1499.00),
('Full Service', 'Complete service with fluids and inspection', 3999.00),
('Oil Change', 'Engine oil and filter replacement', 799.00),
('Brake Inspection and Repair', 'Pads, discs and brake fluid check', 1299.00),
('Wheel Alignment', 'Alignment and balancing', 699.00),
('AC Service', 'AC gas, filter and cooling check', 1799.00);

INSERT INTO bookings (Customer_name, Phone, Email, Car_model, Service_id, Branch_id, Booking_date, Slot, Status) VALUES
('Rohit Sharma', '9810000001', 'rohit@mail.com', 'Maruti Swift', 1, 1, '2026-11-20', '10:00:00', 'Done'),
('Priya Verma', '9810000002', 'priya@mail.com', 'Hyundai i20', 2, 2, '2026-11-22', '12:00:00', 'Done'),
('Amit Jain', '9810000003', 'amit@mail.com', 'Honda City', 3, 1, '2026-11-28', '14:00:00', 'Done'),
('Neha Patel', '9810000004', 'neha@mail.com', 'Tata Nexon', 4, 2, '2026-12-02', '10:00:00', 'Done'),
('Karan Singh', '9810000005', 'karan@mail.com', 'Mahindra XUV300', 5, 1, '2026-12-05', '16:00:00', 'Cancelled'),
('Sana Khan', '9810000006', 'sana@mail.com', 'Maruti Baleno', 6, 2, '2026-12-09', '12:00:00', 'In Progress'),
('Vikas Mehta', '9810000007', 'vikas@mail.com', 'Hyundai Creta', 2, 1, '2026-12-11', '10:00:00', 'Confirmed'),
('Anita Rao', '9810000008', 'anita@mail.com', 'Kia Seltos', 1, 2, '2026-12-12', '14:00:00', 'Pending'),
('Deepak Joshi', '9810000009', 'deepak@mail.com', 'Toyota Innova', 3, 1, '2026-12-13', '12:00:00', 'Pending'),
('Pooja Nair', '9810000010', 'pooja@mail.com', 'Honda Amaze', 5, 1, '2026-12-14', '16:00:00', 'Pending');