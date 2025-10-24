INSERT INTO Customers (customer_id, key_contact_name, address, membership_level)
VALUES 
(1001, 'Sarah Johnson', '742 Evergreen Terrace, Springfield, OR 97477', 'Standard'),
(1002, 'Michael Chen', '123 Main Street, Apt 4B, Portland, OR 97204', 'Premium'),
(1003, 'Jennifer Williams', '8200 NE 42nd Ave, Vancouver, WA 98665', 'Premium'),
(1004, 'Robert Garcia', '1578 Pacific Ave, Tacoma, WA 98402', 'Standard'),
(1005, 'Elizabeth Taylor', '455 Park Place, Seattle, WA 98101', 'Standard'),
(1006, 'James Wilson', '9720 SW Washington Square Rd, Tigard, OR 97223', 'Premium'),
(1007, 'Patricia Martinez', '4000 SW 117th Ave, Beaverton, OR 97005', 'Premium'),
(1008, 'David Thompson', '500 Pine Street, Suite 200, Seattle, WA 98101', 'Standard'),
(1009, 'Linda Rodriguez', '1025 NW Couch St, Portland, OR 97209', 'Premium'),
(1010, 'Richard Brown', '7700 NE 82nd Ave, Vancouver, WA 98662', 'Standard');

INSERT INTO Products (product_id, product_name, description, cost_price, selling_price, amount)
VALUES 
(101, 'Fender Stratocaster', 'Electric Guitar - Sunburst', 18000, 29900, 10),
(102, 'Casio CT-X700', 'Portable Keyboard - 61 Keys', 5000, 7990, 10),
(103, 'Yamaha P-125', 'Digital Piano - 88 Weighted Keys', 16000, 23900, 10),
(104, 'Pearl Export Series', 'Drum Kit - 5-Piece', 14500, 21900, 10),
(105, 'Shure SM58', 'Vocal Microphone', 2200, 3290, 10);

#(106, 'Martin D-28', 'Acoustic Guitar - Dreadnought', 1899.00, 2799.99, 4),
#(107, 'Roland JD-XI', 'Synthesizer - Analog/Digital', 329.99, 499.99, 10),
#(108, 'Ibanez SR505', '5-String Bass Guitar - Brown Mahogany', 450.00, 699.99, 7),
#(109, 'Zildjian A Custom Pack', 'Cymbal Set - 4 Pieces', 549.50, 799.99, 9),
#(110, 'Korg Minilogue', 'Analog Synthesizer - 4-Voice', 359.99, 519.99, 11),
#(111, 'Audio-Technica AT2020', 'Condenser Microphone', 79.50, 129.99, 18),
#(112, 'Yamaha YAS-280', 'Alto Saxophone - Standard', 899.00, 1299.99, 5),
#(113, 'Line 6 Helix Floor', 'Guitar Effects Processor', 1199.00, 1699.99, 6),
#(114, 'Casio CT-X700', 'Portable Keyboard - 61 Keys', 149.50, 229.99, 20),
#(115, 'Taylor 214ce', 'Acoustic-Electric Guitar - Grand Auditorium', 899.00, 1399.99, 7);

INSERT INTO Employees (employee_id, employee_name, position)
VALUES 
(1, 'David Foster', 'Store Manager'),
(2, 'Alicia Keys', 'Assistant Manager'),
(3, 'Marcus Miller', 'Sales Associate'),
(4, 'Sheila E. Thompson', 'Guitar Specialist'),
(5, 'John Mayer', 'Keyboard Instructor'),
(6, 'Diana Krall', 'Piano Department Lead'),
(7, 'Victor Wooten', 'Bass Specialist'),
(8, 'Cindy Blackman', 'Drum Department Lead'),
(9, 'Carlos Santana', 'Senior Sales Associate'),
(10, 'Esperanza Spalding', 'Brass & Woodwind Specialist'),
(11, 'Herbie Hancock', 'Repair Technician'),
(12, 'Norah Jones', 'Customer Service Representative'),
(13, 'Questlove Thompson', 'Inventory Manager'),
(14, 'Steve Gadd', 'Lesson Coordinator'),
(15, 'Tina Weymouth', 'Accounting Specialist');