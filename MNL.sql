CREATE DATABASE MNL;
USE MNL;

CREATE TABLE USERS (
	USER_ID INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, 
    USERNAME VARCHAR(30) NOT NULL,
    EMAIL_ADDRESS VARCHAR(30) NOT NULL,
    PASSCODE VARCHAR (256) NOT NULL
);

CREATE TABLE SHOWS (
	SHOW_ID INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    TITLE VARCHAR(30) NOT NULL,
    IMAGE VARCHAR(255) NOT NULL,
    AIRING_STATUS VARCHAR(30) NOT NULL,
    SEASON_NO INT UNSIGNED NOT NULL,
    EPISODE_NO INT UNSIGNED NOT NULL,
    GENRE VARCHAR(100) NOT NULL
);

CREATE TABLE WATCHLIST (
	RECORD_ID INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    USER_ID INT UNSIGNED NOT NULL,
    SHOW_ID INT UNSIGNED NOT NULL, 
    CURRENT_EPISODE INT UNSIGNED NOT NULL,
    SHOW_STATUS VARCHAR(30) NOT NULL,
	FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID)
		ON DELETE CASCADE,
	FOREIGN KEY (SHOW_ID) REFERENCES SHOWS(SHOW_ID)
		ON DELETE CASCADE
);

INSERT INTO SHOWS(TITLE, IMAGE, AIRING_STATUS, SEASON_NO, EPISODE_NO, GENRE) VALUES 
	("Arcane", "arcane_s1.jpg", "Completed", 1, 9, "Animation, Steampunk, Action, Fantasy"), 
	("Arcane", "arcane_s2.jpg", "Upcoming", 2, 0, "Animation, Steampunk, Action, Fantasy"),

	("Stranger Things", "stranger_things_s1.jpg", "Completed", 1, 8, "Drama, Fantasy, Horror"),
	("Stranger Things", "stranger_things_s2.jpg", "Completed", 2, 9, "Drama, Fantasy, Horror"),
	("Stranger Things", "stranger_things_s3.jpg", "Completed", 3, 8, "Drama, Fantasy, Horror"),
	("Stranger Things", "stranger_things_s4.jpg", "Completed", 4, 9, "Drama, Fantasy, Horror"),

	("The Witcher", "the_witcher_s1.jpg", "Completed", 1, 8, "Action, Adventure, Drama"),
	("The Witcher", "the_witcher_s2.jpg", "Completed", 2, 8, "Action, Adventure, Drama"),
	("The Witcher", "the_witcher_s3.jpg", "Completed", 3, 8, "Action, Adventure, Drama"),

	("Money Heist", "money_heist_s1.jpg", "Completed", 1, 13, "Action, Crime, Drama"),
	("Money Heist", "money_heist_s2.jpg", "Completed", 2, 9, "Action, Crime, Drama"),
	("Money Heist", "money_heist_s3.jpg", "Completed", 3, 8, "Action, Crime, Drama"),
	("Money Heist", "money_heist_s4.jpg", "Completed", 4, 8, "Action, Crime, Drama"),
	("Money Heist", "money_heist_s5.jpg", "Completed", 5, 10, "Action, Crime, Drama"),

	("Bridgerton", "bridgerton_s1.jpg", "Completed", 1, 8, "Drama, Romance"),
	("Bridgerton", "bridgerton_s2.jpg", "Completed", 2, 8, "Drama, Romance"),

	("The Crown", "the_crown_s1.jpg", "Completed", 1, 10, "Biography, Drama, History"),
	("The Crown", "the_crown_s2.jpg", "Completed", 2, 10, "Biography, Drama, History"),
	("The Crown", "the_crown_s3.jpg", "Completed", 3, 10, "Biography, Drama, History"),
	("The Crown", "the_crown_s4.jpg", "Completed", 4, 10, "Biography, Drama, History"),
	("The Crown", "the_crown_s5.jpg", "Completed", 5, 10, "Biography, Drama, History"),

	("Ozark", "ozark_s1.jpg", "Completed", 1, 10, "Crime, Drama, Thriller"),
	("Ozark", "ozark_s2.jpg", "Completed", 2, 10, "Crime, Drama, Thriller"),
	("Ozark", "ozark_s3.jpg", "Completed", 3, 10, "Crime, Drama, Thriller"),
	("Ozark", "ozark_s4.jpg", "Completed", 4, 14, "Crime, Drama, Thriller"),

	("The Umbrella Academy", "the_umbrella_academy_s1.jpg", "Completed", 1, 10, "Action, Adventure, Comedy"),
	("The Umbrella Academy", "the_umbrella_academy_s2.jpg", "Completed", 2, 10, "Action, Adventure, Comedy"),
	("The Umbrella Academy", "the_umbrella_academy_s3.jpg", "Completed", 3, 10, "Action, Adventure, Comedy");

-- SELECT VIEWS AND TABLES
SELECT * FROM USERS;
SELECT * FROM SHOWS;
SELECT * FROM WATCHLIST;	

-- DROP VIEWS AND TABLES
DROP TABLE USERS;
DROP TABLE SHOWS;
DROP TABLE WATCHLIST;