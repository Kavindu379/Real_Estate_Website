-- Optional fictional listings for demonstrations. Run after database.sql.
-- Existing rows with the same sample title are left untouched.
USE real_estate;

INSERT INTO properties (user_id, title, description, price, address, image_filename, bedrooms, bathrooms, square_feet, property_type, listing_type, city, district, features)
SELECT NULL, samples.title, samples.description, samples.price, samples.address, samples.image_filename,
       samples.bedrooms, samples.bathrooms, samples.square_feet, samples.property_type,
       CASE WHEN samples.title = 'Sample: Coastal Apartment in Galle' THEN 'Rent' ELSE 'Sale' END,
       samples.address,
       CASE WHEN samples.address IN ('Colombo 05', 'Sri Jayawardenepura Kotte', 'Nugegoda') THEN 'Colombo'
            WHEN samples.address = 'Negombo' THEN 'Gampaha' ELSE samples.address END,
       'Sample property features: convenient location and nearby amenities.'
FROM (
    SELECT 'Sample: Garden House in Kotte' AS title, 'A bright family home with a private garden and a welcoming living area. This is a fictional demonstration listing.' AS description, 42500000.00 AS price, 'Sri Jayawardenepura Kotte' AS address, 'prop_sample_2.jpg' AS image_filename, 3 AS bedrooms, 2 AS bathrooms, 2100 AS square_feet, 'House' AS property_type
    UNION ALL SELECT 'Sample: City Apartment in Colombo', 'A modern apartment close to city amenities, with an open living space and balcony. This is a fictional demonstration listing.', 36500000.00, 'Colombo 05', 'prop_sample_3.jpg', 2, 2, 1250, 'Apartment'
    UNION ALL SELECT 'Sample: Hillside Home in Kandy', 'A peaceful hillside home with generous indoor and outdoor space. This is a fictional demonstration listing.', 28500000.00, 'Kandy', 'prop_sample_4.jpg', 4, 3, 2400, 'House'
    UNION ALL SELECT 'Sample: Coastal Apartment in Galle', 'An airy apartment within easy reach of the coast and local shops. This is a fictional demonstration listing.', 150000.00, 'Galle', 'prop_sample_5.jpg', 2, 2, 1400, 'Apartment'
    UNION ALL SELECT 'Sample: Residential Land in Negombo', 'A residential plot in a convenient neighbourhood, ready for your next project. This is a fictional demonstration listing.', 12000000.00, 'Negombo', 'prop_sample_6.jpg', 0, 0, 0, 'Land'
    UNION ALL SELECT 'Sample: Commercial Space in Nugegoda', 'A flexible commercial space suited to a small business or office. This is a fictional demonstration listing.', 48000000.00, 'Nugegoda', 'prop_68e61020014194.64967158.jpg', 0, 1, 1800, 'Commercial'
) AS samples
WHERE NOT EXISTS (SELECT 1 FROM properties p WHERE p.title = samples.title);
