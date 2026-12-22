USE veillehub;

SET @t1 = UUID_TO_BIN(UUID(), 1);
SET @t2 = UUID_TO_BIN(UUID(), 1);
SET @t3 = UUID_TO_BIN(UUID(), 1);

INSERT INTO trainers (id, name, email) VALUES
(@t1, 'Sarah Connor', 'sarah.connor@academy.dev'),
(@t2, 'Marcus Vance', 'marcus.vance@academy.dev'),
(@t3, 'Elena Rostova', 'elena.rostova@academy.dev');


SET @s1  = UUID_TO_BIN(UUID(), 1);
SET @s2  = UUID_TO_BIN(UUID(), 1);
SET @s3  = UUID_TO_BIN(UUID(), 1);
SET @s4  = UUID_TO_BIN(UUID(), 1);
SET @s5  = UUID_TO_BIN(UUID(), 1);
SET @s6  = UUID_TO_BIN(UUID(), 1);
SET @s7  = UUID_TO_BIN(UUID(), 1);
SET @s8  = UUID_TO_BIN(UUID(), 1);
SET @s9  = UUID_TO_BIN(UUID(), 1); -- Unpresented topic 1
SET @s10 = UUID_TO_BIN(UUID(), 1); -- Unpresented topic 2

INSERT INTO subjects (id, title, category, difficulty, description, trainer_id) VALUES
(@s1,  'HTML5 & Semantic Web', 'front-end', 1, 'Structuring accessible web pages.', @t1),
(@s2,  'CSS Grid & Flexbox Mastery', 'front-end', 2, 'Modern responsive layout techniques.', @t1),
(@s3,  'React Hooks & State Management', 'front-end', 3, 'Deep dive into useEffect, useMemo, and Context.', @t1),
(@s4,  'RESTful API Design with Node.js', 'back-end', 2, 'Building scalable Express endpoints.', @t2),
(@s5,  'Authentication with JWT & OAuth', 'back-end', 3, 'Securing modern web applications.', @t2),
(@s6,  'Relational Database Normalization', 'database', 2, '1NF through 3NF and schema optimization.', @t3),
(@s7,  'Indexing & Query Performance in MySQL', 'database', 3, 'Using EXPLAIN and B-Tree indexes.', @t3),
(@s8,  'Git Workflows & CI/CD Basics', 'tools', 1, 'Branching strategies and automated testing.', @t2),
(@s9,  'Docker Containerization', 'tools', 2, 'Writing Dockerfiles and Docker Compose.', @t2),
(@s10, 'Agile Communication & Scrum', 'soft skills', 1, 'Effective teamwork and sprint ceremonies.', @t1);

SET @l1  = UUID_TO_BIN(UUID(), 1);
SET @l2  = UUID_TO_BIN(UUID(), 1);
SET @l3  = UUID_TO_BIN(UUID(), 1);
SET @l4  = UUID_TO_BIN(UUID(), 1);
SET @l5  = UUID_TO_BIN(UUID(), 1);
SET @l6  = UUID_TO_BIN(UUID(), 1);
SET @l7  = UUID_TO_BIN(UUID(), 1);
SET @l8  = UUID_TO_BIN(UUID(), 1);
SET @l9  = UUID_TO_BIN(UUID(), 1);
SET @l10 = UUID_TO_BIN(UUID(), 1);
SET @l11 = UUID_TO_BIN(UUID(), 1);
SET @l12 = UUID_TO_BIN(UUID(), 1); 

INSERT INTO learners (id, name, email) VALUES
(@l1,  'Alice Martin', 'alice.m@student.dev'),
(@l2,  'Bob Dupont', 'bob.d@student.dev'),
(@l3,  'Charlie Chen', 'charlie.c@student.dev'),
(@l4,  'Diana Prince', 'diana.p@student.dev'),
(@l5,  'Ethan Hunt', 'ethan.h@student.dev'),
(@l6,  'Fiona Gallagher', 'fiona.g@student.dev'),
(@l7,  'George Miller', 'george.m@student.dev'),
(@l8,  'Hannah Abbott', 'hannah.a@student.dev'),
(@l9,  'Ivan Drago', 'ivan.d@student.dev'),
(@l10, 'Julia Roberts', 'julia.r@student.dev'),
(@l11, 'Kevin Hart', 'kevin.h@student.dev'),
(@l12, 'Liam Neeson', 'liam.n@student.dev');

INSERT INTO presentations (id, subject_id, learner_id, presentation_date, grade) VALUES
-- 12 Graded Presentations
(UUID_TO_BIN(UUID(), 1), @s1, @l1,  '2026-10-01', 16.5),
(UUID_TO_BIN(UUID(), 1), @s2, @l2,  '2026-10-03', 14.0),
(UUID_TO_BIN(UUID(), 1), @s3, @l3,  '2026-10-05', 18.0),
(UUID_TO_BIN(UUID(), 1), @s4, @l4,  '2026-10-08', 15.5),
(UUID_TO_BIN(UUID(), 1), @s5, @l5,  '2026-10-10', 17.0),
(UUID_TO_BIN(UUID(), 1), @s6, @l6,  '2026-10-12', 13.5),
(UUID_TO_BIN(UUID(), 1), @s7, @l7,  '2026-10-15', 19.0),
(UUID_TO_BIN(UUID(), 1), @s8, @l8,  '2026-10-18', 15.0),
(UUID_TO_BIN(UUID(), 1), @s1, @l9,  '2026-10-20', 12.5),
(UUID_TO_BIN(UUID(), 1), @s2, @l10, '2026-10-22', 16.0),
(UUID_TO_BIN(UUID(), 1), @s3, @l11, '2026-10-25', 17.5),
(UUID_TO_BIN(UUID(), 1), @s4, @l1,  '2026-10-28', 18.5),

(UUID_TO_BIN(UUID(), 1), @s5, @l2,  '2026-11-02', NULL),
(UUID_TO_BIN(UUID(), 1), @s6, @l3,  '2026-11-04', NULL),
(UUID_TO_BIN(UUID(), 1), @s7, @l4,  '2026-11-06', NULL);