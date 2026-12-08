USE school_events;


INSERT INTO users (username, email, password_hash, role) VALUES
('admin',     'admin@school.rw',     '$2y$10$FwpfFiZOTxrCWYvBT7qZkuYjRR/cFXSx9VTPfePqq7KU292.1tiiu', 'admin'),
('alice',     'alice@student.rw',    '$2y$10$GCePWbbLFgvPjAtM5aLxAupBTvzeSrnd3tHSD.XP0fjtOBhzNqYy2', 'student'),
('bob',       'bob@student.rw',      '$2y$10$GCePWbbLFgvPjAtM5aLxAupBTvzeSrnd3tHSD.XP0fjtOBhzNqYy2', 'student'),
('claire',    'claire@student.rw',   '$2y$10$GCePWbbLFgvPjAtM5aLxAupBTvzeSrnd3tHSD.XP0fjtOBhzNqYy2', 'student');

INSERT INTO schools (name, location, contact_email) VALUES
('Groupe Scolaire Lavender Hills', 'Kigali, Gasabo',   'info@lavenderhills.rw'),
('Appega Secondary School',  'Rwamagana, Eastern',   'contact@appega.rw'),
('bright star academy',              'kigali, kigali',  'hello@brightstar.rw');

INSERT INTO events (school_id, title, event_date, venue, description) VALUES
(1, 'Annual Science Fair',      '2026-12-05 09:00:00', 'Main Hall',        'Students present science projects to teachers and parents.'),
(1, 'Inter-School Football Cup','2026-12-12 14:00:00', 'School Stadium',   'Friendly football tournament between neighbouring schools.'),
(2, 'Parents Day',              '2026-12-08 10:00:00', 'Auditorium',       'Parents meet teachers and review the term results.'),
(2, 'Cultural Dance Evening',   '2026-12-15 17:30:00', 'Open Courtyard',   'Traditional Intore dance and music performances.'),
(3, 'Career Guidance Workshop', '2026-12-10 08:30:00', 'Room B12',         'Professionals talk about careers in ICT, health and engineering.'),
(3, 'End of Year Graduation',   '2026-12-20 11:00:00', 'Lake View Hall',   'Graduation ceremony for final-year students.');

INSERT INTO rsvps (event_id, user_id, status) VALUES
(1, 3, 'going'),
(1, 4, 'maybe'),
(2, 3, 'going'),
(3, 4, 'going'),
(5, 4, 'not_going'),
(6, 4, 'going');
