-- Back up your database first. Run once on the schema from the previous version.
ALTER TABLE properties
  ADD COLUMN listing_type VARCHAR(10) NOT NULL DEFAULT 'Sale',
  ADD COLUMN city VARCHAR(100) NOT NULL DEFAULT '',
  ADD COLUMN district VARCHAR(100) NOT NULL DEFAULT '',
  ADD COLUMN features TEXT DEFAULT NULL;
CREATE TABLE property_photos (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  property_id INT NOT NULL,
  filename VARCHAR(255) NOT NULL,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE search_filters ADD COLUMN listing_type VARCHAR(10) DEFAULT NULL;
