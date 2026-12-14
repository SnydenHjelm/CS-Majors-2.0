DROP TABLE IF EXISTS player_team;
DROP TABLE IF EXISTS match_bo3;
DROP TABLE IF EXISTS match_bo5;
DROP TABLE IF EXISTS major;
DROP TABLE IF EXISTS player;
DROP TABLE IF EXISTS team;

CREATE TABLE player(
    id int AUTO_INCREMENT PRIMARY KEY,
    alias varchar(30),
    first_name varchar(50),
    last_name varchar(100),
    country varchar(100)
);

CREATE TABLE team(
    id int AUTO_INCREMENT PRIMARY KEY,
    name varchar(50),
    alias varchar(30) DEFAULT null
);

CREATE TABLE major(
    code varchar(5) PRIMARY KEY,
    name varchar(50),
    host varchar(30),
    city varchar(30),
    country varchar(100),
    start_date date,
    end_date date,
    version varchar(5),
    champion int,
    runner_up int,
    mvp int,
    mvp_rating decimal(3,2),

    FOREIGN KEY (champion) REFERENCES team(id),
    FOREIGN KEY (runner_up) REFERENCES team(id),
    FOREIGN KEY (mvp) REFERENCES player(id)
);

CREATE TABLE match_bo3(
    id int AUTO_INCREMENT PRIMARY KEY,
    major varchar(5),
    map1 varchar(20),
    map2 varchar(20),
    map3 varchar(20),
    map1_score varchar(5),
    map2_score varchar(5),
    map3_score varchar(5) DEFAULT null,

    FOREIGN KEY (major) REFERENCES major(code)
);

CREATE TABLE match_bo5(
    id int AUTO_INCREMENT PRIMARY KEY,
    major varchar(5),
    map1 varchar(20),
    map2 varchar(20),
    map3 varchar(20),
    map4 varchar(20),
    map5 varchar(20),
    map1_score varchar(5),
    map2_score varchar(5),
    map3_score varchar(5),
    map4_score varchar(5) DEFAULT null,
    map5_score varchar(5) DEFAULT null,

    FOREIGN KEY (major) REFERENCES major(code)
);

CREATE TABLE player_team(
    player int,
    team int,
    major varchar(5),
    PRIMARY KEY (player, team, major),

    FOREIGN KEY (player) REFERENCES player(id),
    FOREIGN KEY (team) REFERENCES team(id),
    FOREIGN KEY (major) REFERENCES major(code)
);