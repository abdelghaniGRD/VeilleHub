DROP DATABASE IF EXISTS veillehub;

CREATE DATABASE veillehub;

USE veillehub;

DROP TABLE IF EXISTS trainers;

CREATE Table trainers (
  id BINARY(16) PRIMARY KEY DEFAULT (UUID_TO_BIN(UUID(), 1)),
  name varchar(100) not null,
  email varchar(150) not null unique
);

DROP TABLE IF EXISTS subjects;

create Table subjects (
  id BINARY(16) PRIMARY KEY DEFAULT (UUID_TO_BIN(UUID(), 1)),
  title varchar(150) not null,
  category enum( "front-end","back-end","database","tools","soft skills") not null,
  difficulty tinyint not null check (difficulty in (1,2,3)),
  description text,
  created_at date not null default (CURRENT_DATE),
  trainer_id BINARY(16) not null,
  constraint fk_trainer_id 
    foreign key (trainer_id)
    references trainers(id)
);

DROP TABLE IF EXISTS learners;
create Table learners (
  id BINARY(16) PRIMARY KEY DEFAULT (UUID_TO_BIN(UUID(), 1)),
  name varchar(100) not null,
  email varchar(150) not null unique,
  class_name varchar(10) not null default 'A1' 
);

DROP TABLE IF EXISTS presentations;
create Table presentations (
  id BINARY(16) PRIMARY KEY DEFAULT (UUID_TO_BIN(UUID(), 1)),

  learner_id BINARY(16) not null,
  constraint fk_learner_id
    foreign key (learner_id)
    references learners(id)
    ON DELETE CASCADE,

  subject_id BINARY(16) not null,
  constraint fk_subjects
    foreign key (subject_id)
    references subjects(id)
    ON DELETE RESTRICT,
   
  presentation_date date not null,
  grade decimal(4,2) null default null,
  constraint chk_grade
  check (grade >=0 and grade<=20),
  
  feedback text null
);