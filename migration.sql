DROP TABLE mahasiswa;
DROP TABLE prodi;

CREATE TABLE prodi (
	id INT PRIMARY KEY AUTO_INCREMENT,
	nama VARCHAR(100)
);

CREATE TABLE mahasiswa(
	id INT PRIMARY KEY AUTO_INCREMENT,
	nama VARCHAR(100),
	prodi_id INT,
	FOREIGN KEY (prodi_id) REFERENCES prodi(id) ON DELETE CASCADE
);

INSERT INTO prodi (nama) VALUES 
	("Teknik Informatika"),
	("Teknik Multimedia Jaringan"),
	("Teknik Multimedia Digital");

INSERT INTO mahasiswa (nama, prodi_id) VALUES 
	("Nugroho", 1),
	("Naufal", 1),
	("Raffi", 3);