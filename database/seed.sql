-- Local classroom fixtures only. Import once into a fresh schema.
USE cipher;
START TRANSACTION;

INSERT INTO users (id, codename, full_name, email, password_hash, role, status, xp, coins) VALUES
(1, 'admin', 'System Administrator', 'admin@example.test', '$2y$12$v9cuFcIOSt9owVQRWLMD2.HViUWzqWK48sg6AARrspxuZgzPTu9C.', 'admin', 'active', 0, 100),
(2, '0xK3Y_N0D3', 'Demo Agent', 'demo@example.test', '$2y$12$Z.cC.lgQARKx0NYpvfp/p.ztyrA/MeKY86qpib.ymDN3Zq9GEw0zC', 'user', 'active', 50, 115),
(3, 'shadow_byte', 'Locked Agent', 'locked@example.test', '$2y$12$Uqps/3em1BkxXm9mG0acGe9IZpVZhKih6XoMQrJgR9.tjExSBobaC', 'user', 'locked', 0, 100);

INSERT INTO missions (id, code, title, category, difficulty, description, payload, hint, answer, xp, coins) VALUES
(1, 'C-101', 'Caesar''s First Shift', 'Cryptography', 'easy', 'Recover the original message.', 'KHOOR ZRUOG - WKLV LV D WHVW PHVVDJH', 'Shift letters back three places.', 'HELLO WORLD - THIS IS A TEST MESSAGE', 50, 15),
(2, 'L-302', 'Boolean Satisfiability Gate', 'Logic', 'medium', 'Find the only satisfying values of A, B and C. Enter three digits in that order.', '(A OR B) AND NOT B AND (B OR C)', 'Use 1 for true and 0 for false.', '101', 150, 45),
(3, 'L-305', 'Finite State Machine Reachability', 'Logic', 'easy', 'Start at A. Each 1 toggles between A and B. A 0 changes nothing. Enter the final state.', '10111', 'Count the ones.', 'A', 75, 25);

INSERT INTO mission_solves (user_id, mission_id, xp_earned, coins_earned) VALUES (2, 1, 50, 15);
INSERT INTO activity_logs (user_id, event, details, xp, coins) VALUES (2, 'Mission Solved', 'Caesar''s First Shift', 50, 15);
COMMIT;
