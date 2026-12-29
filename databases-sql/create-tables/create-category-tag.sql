
CREATE TABLE category_tag (
    id_Product INT NOT NULL,
    id_Tag INT NOT NULL,

    PRIMARY KEY (id_Product, id_Tag),

    FOREIGN KEY (id_Product)
    REFERENCES Product(id_Product),

    FOREIGN KEY (id_Tag)
    REFERENCES Tag(id_Tag)
    
);