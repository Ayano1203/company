DROP DATABASE if exists company;
CREATE DATABASE company;
USE company;

CREATE TABLE employees
(
    id int auto_increment PRIMARY KEY,
    fname varchar(255),
    lname varchar(255)

);

INSERT INTO employees(fname, lname) values
                                        ('Roy' ,'Trenneman' ),
                                        ('Maurice', 'Moss'),
                                        ('Jen' , 'Barber');

