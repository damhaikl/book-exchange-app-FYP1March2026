INSERT INTO `users` (
        `studentid`,
        `name`,
        `email`,
        `password`,
        `role`,
        `created_at`,
        `updated_at`
    )
VALUES (
        'superadmin01',
        'Super Admin',
        'jalemanokito@gmail.com',
        '$2y$12$0e0wGmMBFYNdwO8.fCO3neC3ZvhLJ6Z1Na2Ola8thS310pPG2vS4K',
        'super_admin',
        NOW(),
        NOW()
    );