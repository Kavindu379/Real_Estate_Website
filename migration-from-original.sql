-- Back up first. Run once against a database created from the original database.sql.
ALTER TABLE properties
 ADD COLUMN user_id INT DEFAULT NULL,
 ADD COLUMN image_filename VARCHAR(255) DEFAULT NULL,
 ADD COLUMN bedrooms INT NOT NULL DEFAULT 0,
 ADD COLUMN bathrooms INT NOT NULL DEFAULT 0,
 ADD COLUMN square_feet INT NOT NULL DEFAULT 0,
 ADD COLUMN property_type VARCHAR(50) NOT NULL DEFAULT 'House',
 ADD CONSTRAINT fk_properties_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE search_filters ADD COLUMN property_type VARCHAR(50) DEFAULT NULL, ADD COLUMN bedrooms INT DEFAULT NULL;
INSERT IGNORE INTO site_content (section, content) VALUES
('about_us_content', 'OnlineProperty.lk helps people discover and share properties across Sri Lanka.'),
('contact_info', 'For questions about a listing, please contact the property owner directly.');
