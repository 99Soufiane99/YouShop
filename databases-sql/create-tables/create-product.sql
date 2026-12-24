
CREATE TABLE Product (
    
    id_Product INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    Reference VARCHAR(15) NOT NULL UNIQUE,
    Description VARCHAR(200) NOT NULL,
    Prix DECIMAL(10,2) NOT NULL CHECK (Prix >= 0),
    date_Create DATE NOT NULL,
    id_Category INT NOT NULL,

    PRIMARY KEY (id_Product),

    FOREIGN KEY (id_Category)
    REFERENCES Category(id_Category)

);