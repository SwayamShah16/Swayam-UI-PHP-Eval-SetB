create database user;
use user;

create table user(name varchar(50),email varchar(50),pass varchar(256),phone varchar(10),dob date,address varchar(100),city varchar(30),user_type enum("individual","business"),preferred_vehicle enum("Two","Four","Commercial"));
desc user;
create table charge_station(stname varchar(50),location varchar(50),city varchar(30),connector_type varchar(20),power int, status varchar(20),technician varchar(30),techemail varchar(50),inspection_date date);
desc charge_station;

select * from user;
alter table user modify dob int;
alter table charge_station modify inspection_date int;
alter table user add id int primary key auto_increment;

alter table charge_station add tid int;
alter table charge_station add constraint foreign key fk (tid) references user(id);

alter table charge_station add sid int primary key auto_increment;