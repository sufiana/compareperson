create table person (
	id serial PRIMARY KEY,
	name VARCHAR(100),
	address varchar(100),
	place_birth varchar(100),
	date_birth date,
	gender numeric(1),
	education numeric(2),
	gpa numeric(5,2),
	hobby varchar(100),
	marital_status numeric(1),
	number_of_dependents numeric(2),
	nik VARCHAR(16),
	npwp varchar(20),
	religion numeric(1),
	status_employe numeric(2),
	start_date date,
	end_date date,
	job_desc text,
	profession numeric(2),
	experience text,
	division numeric(2),
	region numeric(2),
	specific_skill text,
	sallary numeric(11,2),
	achievements text,
	photo varchar(255),
	created_at TIMESTAMP,
	user_created varchar(50),
	updated_at TIMESTAMP,
	user_update varchar(50)
);

create table gender (
id serial PRIMARY key,
name varchar(10)
);

INSERT INTO "public"."gender" ("id", "name") VALUES (1, 'Laki-Laki');
INSERT INTO "public"."gender" ("id", "name") VALUES (2, 'Perempuan');

create table education (
id serial PRIMARY key,
name varchar(10)
);
INSERT INTO "public"."education" ("id", "name") VALUES (1, 'SD / Sederajat');
INSERT INTO "public"."education" ("id", "name") VALUES (2, 'SMP / Sederajat');
INSERT INTO "public"."education" ("id", "name") VALUES (3, 'SMA/SMK / Sederajat');
INSERT INTO "public"."education" ("id", "name") VALUES (4, 'Sarjana (S1)');
INSERT INTO "public"."education" ("id", "name") VALUES (5, 'Magister (S2)');
INSERT INTO "public"."education" ("id", "name") VALUES (6, 'Diploma (D-1)');
INSERT INTO "public"."education" ("id", "name") VALUES (7, 'Diploma (D-2)');
INSERT INTO "public"."education" ("id", "name") VALUES (8, 'Diploma (D-3)');
INSERT INTO "public"."education" ("id", "name") VALUES (9, 'Doktor (S3)');


create table education_detail(
id serial PRIMARY KEY,
id_person INTEGER,
education INTEGER,
institute VARCHAR(255),
year_start VARCHAR(4),
year_end VARCHAR(4)
);

create table marital_status (
id serial PRIMARY key,
name varchar(50));
INSERT INTO "public"."marital_status" ("id", "name") VALUES (1, 'Belum Menikah');
INSERT INTO "public"."marital_status" ("id", "name") VALUES (2, 'Menikah');
INSERT INTO "public"."marital_status" ("id", "name") VALUES (3, 'Cerai Hidup');
INSERT INTO "public"."marital_status" ("id", "name") VALUES (4, 'Cerai Mati');



create table divisi(
id serial PRIMARY key,
name varchar(255)
);
INSERT INTO "public"."divisi" ("id", "name") VALUES (1, 'Regional Enterprise Commercial Management Sumbagut');
INSERT INTO "public"."divisi" ("id", "name") VALUES (2, 'Agent CX High Value Customer (HVC)');
INSERT INTO "public"."divisi" ("id", "name") VALUES (3, 'Corporate Comunication Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (4, 'Network Operations and Productivity');
INSERT INTO "public"."divisi" ("id", "name") VALUES (5, 'Mobile Perf & Analytics Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (6, 'Integrated Procurement Area Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (7, 'Mobile Segment GTM Area Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (8, 'Legal Businnes Partner Sumbagut');
INSERT INTO "public"."divisi" ("id", "name") VALUES (9, 'General Service West Area Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (10, 'Network Deployment Support Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (11, 'Digital Marketing Operation (DMO)');
INSERT INTO "public"."divisi" ("id", "name") VALUES (12, 'Network Engineering Support And Consolidation Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (13, 'Household Segment GTM Area Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (14, 'Infrastructure Management Sumbagut');
INSERT INTO "public"."divisi" ("id", "name") VALUES (15, 'Finance Business Partner Sumatera Department');
INSERT INTO "public"."divisi" ("id", "name") VALUES (16, 'Personal Asisten Customer Retention Operations');
INSERT INTO "public"."divisi" ("id", "name") VALUES (17, 'Consumer Business Growth And Channel Partnership Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (18, 'Region Network Operations And Productivity Sumbagut Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (19, 'Network Deployment Support Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (20, 'Enterprise Business Operations Sumbagut');
INSERT INTO "public"."divisi" ("id", "name") VALUES (21, 'Household Consumer Business Region Sumbagut Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (22, 'Network Operations Productivity');
INSERT INTO "public"."divisi" ("id", "name") VALUES (23, 'Consumer Business Growth And Analytics Area Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (24, 'Finance Business Partner West Area Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (25, 'DLS and Direct Sales Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (26, 'Sales Program');
INSERT INTO "public"."divisi" ("id", "name") VALUES (27, 'Consumer Business Growth and Analytics Area Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (28, 'Territory and Household Partnership Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (29, 'Consumer Business Growth and Analytics Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (30, 'Consumer Business Region Sumbagut Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (31, 'Consumer Business Growth and Channel Partnership Area Sumatera Division');
INSERT INTO "public"."divisi" ("id", "name") VALUES (32, 'Customer Retention and Collection Area Sumatera');
INSERT INTO "public"."divisi" ("id", "name") VALUES (33, 'Customer Care and Retention Area Sumatera Division');



create table region(
id serial PRIMARY key,
name varchar(255)
);
INSERT INTO "public"."region" ("id", "name") VALUES (1, 'SUMATERA');
INSERT INTO "public"."region" ("id", "name") VALUES (2, 'SUMBAGUT');
INSERT INTO "public"."region" ("id", "name") VALUES (3, 'SUMBAGTENG');
INSERT INTO "public"."region" ("id", "name") VALUES (4, 'SUMBAGSEL');

create table religion
(
id serial PRIMARY key,
name VARCHAR(20)
);

INSERT INTO "public"."religion" ("id", "name") VALUES (1, 'Islam');
INSERT INTO "public"."religion" ("id", "name") VALUES (2, 'Kristen Protestan');
INSERT INTO "public"."religion" ("id", "name") VALUES (3, 'Kristen Katolik');
INSERT INTO "public"."religion" ("id", "name") VALUES (4, 'Hindu');
INSERT INTO "public"."religion" ("id", "name") VALUES (5, 'Budha');
INSERT INTO "public"."religion" ("id", "name") VALUES (6, 'Konghucu');

create table status_employe
(id serial PRIMARY KEY,
name varchar(50));
INSERT INTO "public"."status_employe" ("id", "name") VALUES (1, 'Karyawan Tetap');
INSERT INTO "public"."status_employe" ("id", "name") VALUES (2, 'Karyawan Kontrak');
INSERT INTO "public"."status_employe" ("id", "name") VALUES (3, 'Tenaga Alih Daya');
INSERT INTO "public"."status_employe" ("id", "name") VALUES (4, 'Karyawan Magang / Trainee');
INSERT INTO "public"."status_employe" ("id", "name") VALUES (5, 'Karyawan Pobation');
INSERT INTO "public"."status_employe" ("id", "name") VALUES (6, 'Karyawan Harian Lepas / Freelance');



create table profession (
id serial PRIMARY key,
name varchar(100));

INSERT INTO "public"."profession" ("id", "name") VALUES (1, 'Officer');
INSERT INTO "public"."profession" ("id", "name") VALUES (2, 'Data Scientist');
INSERT INTO "public"."profession" ("id", "name") VALUES (3, 'Internship (Magang)');
INSERT INTO "public"."profession" ("id", "name") VALUES (4, 'Manager');
INSERT INTO "public"."profession" ("id", "name") VALUES (5, 'Account Manager');
INSERT INTO "public"."profession" ("id", "name") VALUES (6, 'Customer Service Representative');
INSERT INTO "public"."profession" ("id", "name") VALUES (7, 'Supervisor');
INSERT INTO "public"."profession" ("id", "name") VALUES (8, 'Software Engineer');
INSERT INTO "public"."profession" ("id", "name") VALUES (9, 'Engineer');
INSERT INTO "public"."profession" ("id", "name") VALUES (10, 'Product Manager');
INSERT INTO "public"."profession" ("id", "name") VALUES (11, 'Business Analyst');
INSERT INTO "public"."profession" ("id", "name") VALUES (12, 'Marketing');
INSERT INTO "public"."profession" ("id", "name") VALUES (13, 'Network Engineer');
INSERT INTO "public"."profession" ("id", "name") VALUES (14, 'IT Business Partner');
INSERT INTO "public"."profession" ("id", "name") VALUES (15, 'NOC Engineer');
INSERT INTO "public"."profession" ("id", "name") VALUES (16, 'Secretary');
INSERT INTO "public"."profession" ("id", "name") VALUES (17, 'Technical Support');
INSERT INTO "public"."profession" ("id", "name") VALUES (18, 'Senior Account Manager');
INSERT INTO "public"."profession" ("id", "name") VALUES (19, 'Senior Pre-Sales');
INSERT INTO "public"."profession" ("id", "name") VALUES (20, 'Senior Performance Marketing');
INSERT INTO "public"."profession" ("id", "name") VALUES (21, 'Senior IT Enterprise Architect');
INSERT INTO "public"."profession" ("id", "name") VALUES (22, 'Product Manager');
INSERT INTO "public"."profession" ("id", "name") VALUES (23, 'Sales Executive');
INSERT INTO "public"."profession" ("id", "name") VALUES (24, 'Digital Marketing Specialist');
INSERT INTO "public"."profession" ("id", "name") VALUES (25, 'Customer Service Representative');
INSERT INTO "public"."profession" ("id", "name") VALUES (26, 'Call Center Agent');
INSERT INTO "public"."profession" ("id", "name") VALUES (27, 'Relationship Manager');

