-----------------------------------------
-- Drop old schema
-----------------------------------------

DROP SCHEMA IF EXISTS lbaw2444 CASCADE;
CREATE SCHEMA IF NOT EXISTS lbaw2444;
SET search_path TO lbaw2444;

-----------------------------------------
-- Types
-----------------------------------------

-- Layout type definition
CREATE TYPE Layout AS ENUM('None', 'RightUp', 'RightDown', 'LeftUp', 'LeftDown');


-- Priority domain definition
CREATE TYPE Priority AS ENUM('High', 'Medium', 'Low');


-- EventType domain definition
CREATE TYPE EventType AS ENUM('Task_Created', 'Task_Completed', 'Task_Priority_Changed', 'Task_Deactivated', 'Task_Assigned', 'Task_Unassigned');


-- NotificationType domain definition
CREATE TYPE NotificationType AS ENUM('Coordinator_Change', 'Accepted_Invite', 'Task_Completed', 'Assigned_Task');

-----------------------------------------
-- Tables
-----------------------------------------


-- R01: country
CREATE TABLE country (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);


-- R02: city
CREATE TABLE city (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    country INT NOT NULL REFERENCES country(id) ON DELETE CASCADE
);


-- R03: account_image
CREATE TABLE account_image (
    id serial PRIMARY KEY,
    image VARCHAR(255) NOT NULL
);




-- R04: account
CREATE TABLE account (
    id SERIAL PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    workfield VARCHAR(255),
    city INT REFERENCES city(id) ON DELETE SET NULL,
    blocked BOOLEAN NOT NULL DEFAULT FALSE,
    admin BOOLEAN NOT NULL DEFAULT FALSE,
    account_image_id INT UNIQUE REFERENCES account_image(id) ON DELETE SET NULL,
    remember_token VARCHAR
);


-- R05: project
CREATE TABLE project (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    isPublic BOOLEAN NOT NULL DEFAULT FALSE,
    archived BOOLEAN NOT NULL DEFAULT FALSE,
    createDate DATE NOT NULL DEFAULT CURRENT_DATE CHECK (createDate <= CURRENT_DATE),
    finishDate DATE CHECK (finishDate IS NULL OR createDate < finishDate),
    project_coordinator_id INT NOT NULL REFERENCES account(id)
);


-- R06: project_member
CREATE TABLE project_member (
    account INT REFERENCES account(id) ON DELETE CASCADE,
    project INT REFERENCES project(id) ON DELETE CASCADE,
    is_favourite BOOLEAN NOT NULL DEFAULT FALSE,
    forum_component Layout NOT NULL DEFAULT 'None',
    analytics_component Layout NOT NULL DEFAULT 'None',
    members_component Layout NOT NULL DEFAULT 'None',
    productivity_component Layout NOT NULL DEFAULT 'None',
    PRIMARY KEY (account, project)
);


-- R07: invitation
CREATE TABLE invitation (
    id SERIAL PRIMARY KEY,
    project INT NOT NULL REFERENCES project(id) ON DELETE CASCADE,
    account INT NOT NULL REFERENCES account(id) ON DELETE CASCADE,
    accepted BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT unique_project_account UNIQUE (project, account)
);


-- R08: task_table
CREATE TABLE task_table (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    project INT NOT NULL REFERENCES project(id) ON DELETE CASCADE,
    position INT NOT NULL CHECK (position >= 0),
    CONSTRAINT unique_project_position UNIQUE (project, position),
    CONSTRAINT unique_project_name UNIQUE (project, name)
);


-- R09: task
CREATE TABLE task (
    id SERIAL PRIMARY KEY,
    task_table INT NOT NULL REFERENCES task_table(id),
    name VARCHAR(255) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL DEFAULT CURRENT_DATE CHECK (start_date <= CURRENT_DATE),
    deadline_date DATE CHECK (deadline_date IS NULL OR start_date <= deadline_date),
    finish_date DATE CHECK (finish_date IS NULL OR start_date <= finish_date),
    priority Priority NOT NULL,
    position INT NOT NULL,
    CONSTRAINT unique_task_table_position UNIQUE (task_table, position)
);


-- R10: account_task
CREATE TABLE account_task (
    account INT REFERENCES account(id) ON DELETE CASCADE,
    task INT REFERENCES task(id) ON DELETE CASCADE,
    PRIMARY KEY (account, task)
);


-- R11: project_event
CREATE TABLE project_event (
    id SERIAL PRIMARY KEY,
    account INT NOT NULL REFERENCES account(id),
    task INT NOT NULL REFERENCES task(id),
    time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP CHECK (time <= CURRENT_TIMESTAMP),
    event_type EventType NOT NULL
);


-- R12: comment
CREATE TABLE comment (
    id SERIAL PRIMARY KEY,
    account INT NOT NULL REFERENCES account(id),
    content TEXT NOT NULL,
    create_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP CHECK (create_date <= CURRENT_TIMESTAMP),
    task INT NOT NULL REFERENCES task(id)
);


-- R13: forum_message
CREATE TABLE forum_message (
    id SERIAL PRIMARY KEY,
    account INT NOT NULL REFERENCES account(id),
    project INT NOT NULL REFERENCES project(id),
    content TEXT NOT NULL,
    create_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP CHECK (create_date <= CURRENT_TIMESTAMP)
);


-- R14: notification
CREATE TABLE notification (
    id SERIAL PRIMARY KEY,
    type NotificationType NOT NULL,
    create_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP CHECK (create_date <= CURRENT_TIMESTAMP),
    viewed BOOLEAN NOT NULL DEFAULT FALSE,
    emitted_to INT NOT NULL REFERENCES account(id) ON DELETE CASCADE,
    checked BOOLEAN NOT NULL DEFAULT FALSE,
    project INT REFERENCES project(id) CHECK ((type IN('Coordinator_Change', 'Accepted_Invite') AND project != NULL) OR project IS NULL),
    project_event INT REFERENCES project_event(id) CHECK ((type IN('Task_Completed', 'Assigned_Task') AND project_event != NULL) OR project_event IS NULL)
);

-- R15: recover password
CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE
);


-----------------------------------------
-- INDEXES
-----------------------------------------


CREATE INDEX notification_user ON notification USING btree(emitted_to);


CREATE INDEX comments_task ON comment USING btree(task);


CREATE INDEX projectEvent_task ON project_event USING btree(task);


CREATE INDEX task_taskTable ON task USING btree(task_table);


CREATE INDEX taskTable_project ON task_table USING btree(project);


-----------------------------------------
-- FULL-TEXT SEARCH INDEXES
----------------------------------------
--Full-text search index 1


-- Add the tsvectors column of type TSVECTOR
ALTER TABLE project ADD COLUMN tsvectors TSVECTOR;


-- Function to update the tsvectors field
DROP FUNCTION IF EXISTS project_search_update_tsvector();
CREATE FUNCTION project_search_update_tsvector() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
      NEW.tsvectors :=
         setweight(to_tsvector('english', coalesce(NEW.name, ' ')), 'A') ||
         setweight(to_tsvector('english', coalesce(NEW.description, ' ')), 'B');
      RETURN NEW;
   END IF;


   IF TG_OP = 'UPDATE' THEN
      IF NEW.name <> OLD.name OR NEW.description <> OLD.description THEN
         NEW.tsvectors :=
            setweight(to_tsvector('english', coalesce(NEW.name, ' ')), 'A') ||
            setweight(to_tsvector('english', coalesce(NEW.description, ' ')), 'B');
      END IF;
      RETURN NEW;
   END IF;


   RETURN NULL; 
END;
$$ LANGUAGE plpgsql;


-- Trigger to update tsvectors before INSERT or UPDATE on the project table
CREATE TRIGGER project_search_update
   BEFORE INSERT OR UPDATE ON project
   FOR EACH ROW
   EXECUTE PROCEDURE project_search_update_tsvector();


-- Create a GiST index on the tsvectors column
CREATE INDEX project_search_idx ON project USING GiST(tsvectors);


--Full-text search index 2


-- Add the tsvectors column of type TSVECTOR to the task table
ALTER TABLE task ADD COLUMN tsvectors TSVECTOR;


-- Function to update the tsvectors field for task
DROP FUNCTION IF EXISTS task_search_update_tsvector();
CREATE FUNCTION task_search_update_tsvector() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
      NEW.tsvectors :=
         setweight(to_tsvector('english', coalesce(NEW.name, ' ')), 'A') ||
         setweight(to_tsvector('english', coalesce(NEW.description, ' ')), 'B') ||
         setweight(to_tsvector('english', coalesce((
                                            select string_agg(content, ' ')
                                            from comment
                                            where task = NEW.id
                                            ), ' ')), 'C');
      RETURN NEW;
   END IF;


   IF TG_OP = 'UPDATE' THEN
      IF NEW.name <> OLD.name OR NEW.description <> OLD.description THEN
         NEW.tsvectors :=
            setweight(to_tsvector('english', coalesce(NEW.name, ' ')), 'A') ||
            setweight(to_tsvector('english', coalesce(NEW.description, ' ')), 'B') ||
             setweight(to_tsvector('english', coalesce((
                                                select string_agg(content, ' ')
                                                from comment
                                                where task = NEW.id
                                                ), ' ')), 'C');
      	END IF;
	RETURN NEW;
   END IF;


   RETURN NULL; 
END;
$$ LANGUAGE plpgsql;


-- Trigger to update tsvectors before INSERT or UPDATE on the task table
CREATE TRIGGER task_search_update 
   BEFORE INSERT OR UPDATE ON task 
   FOR EACH ROW 
   EXECUTE PROCEDURE task_search_update_tsvector();


-- Create a GiST index on the tsvectors column
CREATE INDEX task_search_idx ON task USING GIN(tsvectors);




-----------------------------------------
-- TRIGGERS and UDFs
-----------------------------------------


--TRIGGER01: Administrators can not be banned ->BR01
CREATE OR REPLACE FUNCTION check_account_ban() RETURNS TRIGGER AS $BODY$
BEGIN
   IF NEW.blocked = TRUE AND NEW.admin = TRUE AND OLD.blocked IS DISTINCT FROM NEW.blocked THEN
      RAISE EXCEPTION 'Administrators cannot be banned';
   END IF;
   IF NEW.admin = TRUE AND NEW.blocked = TRUE AND OLD.admin IS DISTINCT FROM NEW.admin THEN
      RAISE EXCEPTION 'A banned account cannot be set as an administrator';
   END IF;
RETURN NEW;
END
$BODY$ LANGUAGE plpgsql;


CREATE TRIGGER check_account_ban
   BEFORE UPDATE OF blocked, admin
   ON "account"
   FOR EACH ROW
   EXECUTE PROCEDURE check_account_ban();


--TRIGGER02: A user can only send messages in forums related to projects they are members of -> BR04
CREATE OR REPLACE FUNCTION check_account_in_project_for_forum_message() RETURNS TRIGGER AS $$
BEGIN
   IF NOT EXISTS (
      SELECT 1
      FROM project_member
      WHERE account = NEW.account AND project = NEW.project
   ) THEN
      RAISE EXCEPTION 'User can only send messages in forums related to projects they are members of';
   END IF;
   RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER check_account_in_project_for_forum_message
   BEFORE INSERT ON forum_message
   FOR EACH ROW
   EXECUTE PROCEDURE check_account_in_project_for_forum_message();



--TRIGGER03: When project members are removed from a project, they must also be removed from all task assignments related to that project. -> BR05
CREATE OR REPLACE FUNCTION delete_user_tasks() RETURNS TRIGGER AS $$
DECLARE 
    task_id INT;
BEGIN
    FOR task_id IN
        SELECT task_.id 
        FROM account_task at
        JOIN task task_ ON at.task = task_.id
        JOIN task_table tasktable ON task_.task_table = tasktable.id 
        WHERE at.account = OLD.account 
        AND tasktable.project = OLD.project
    LOOP
        DELETE FROM account_task
        WHERE account = OLD.account AND task = task_id;
        INSERT INTO project_event (account, task, event_type) 
        VALUES (OLD.account, task_id, 'Task_Unassigned'); 
    END LOOP;

    RETURN OLD;
END
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_project_member
AFTER DELETE ON project_member
FOR EACH ROW
EXECUTE FUNCTION delete_user_tasks();



--TRIGGER04: Users can only be assigned tasks in projects they are members of -> BR09
CREATE OR REPLACE FUNCTION check_account_membership_in_project() RETURNS TRIGGER AS $$
BEGIN
   IF NOT EXISTS (
     SELECT 1
     FROM project_member pm
     JOIN task t ON t.id = NEW.task
     JOIN task_table tt ON t.task_table = tt.id
     WHERE pm.account = NEW.account
       AND pm.project = tt.project
   ) THEN
      RAISE EXCEPTION 'User is not a member of the project related to this task';
   END IF;
   RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER check_account_membership_in_project
   BEFORE INSERT OR UPDATE ON account_task
   FOR EACH ROW
   EXECUTE PROCEDURE check_account_membership_in_project();



--TRIGGER05: A user cannot have more than one component in the same position within the same project -> BR11
CREATE OR REPLACE FUNCTION check_unique_component_layout() RETURNS TRIGGER AS $$
BEGIN
   IF NEW.forum_component != 'None' AND
      (NEW.forum_component = NEW.analytics_component
       OR NEW.forum_component = NEW.members_component
       OR NEW.forum_component = NEW.productivity_component) THEN
      RAISE EXCEPTION 'Forum component layout is already in use by another component in this project';
   END IF;


   IF NEW.analytics_component != 'None' AND
      (NEW.analytics_component = NEW.forum_component
       OR NEW.analytics_component = NEW.members_component
       OR NEW.analytics_component = NEW.productivity_component) THEN
      RAISE EXCEPTION 'Analytics component layout is already in use by another component in this project';
   END IF;


   IF NEW.members_component != 'None' AND
      (NEW.members_component = NEW.forum_component
       OR NEW.members_component = NEW.analytics_component
       OR NEW.members_component = NEW.productivity_component) THEN
      RAISE EXCEPTION 'Members component layout is already in use by another component in this project';
   END IF;


   IF NEW.productivity_component != 'None' AND
      (NEW.productivity_component = NEW.forum_component
       OR NEW.productivity_component = NEW.analytics_component
       OR NEW.productivity_component = NEW.members_component) THEN
      RAISE EXCEPTION 'Productivity component layout is already in use by another component in this project';
   END IF;
   RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER check_unique_component_layout
   BEFORE INSERT OR UPDATE ON project_member
   FOR EACH ROW
   EXECUTE PROCEDURE check_unique_component_layout();


--TRIGGER06: When a project coordinator exits the project, a new coordinator is assigned if there are other project members. If no members remain, the project is automatically archived -> BR12
CREATE OR REPLACE FUNCTION handle_coordinator_exit() RETURNS TRIGGER AS $$
DECLARE
    remaining_member INT;
BEGIN
    IF OLD.account IN (SELECT project_coordinator_id
                   FROM project
                   WHERE id = OLD.project) THEN
        SELECT account INTO remaining_member
        FROM project_member
        WHERE project = OLD.project AND account != OLD.account
        LIMIT 1;


       IF remaining_member IS NOT NULL THEN
           UPDATE project
           SET project_coordinator_id = remaining_member
           WHERE id = OLD.project;
       ELSE
           UPDATE project
           SET archived = TRUE
           WHERE id = OLD.project;
       END IF;

    END IF;


RETURN OLD;
END;
$$ LANGUAGE plpgsql;


CREATE TRIGGER coordinator_exit_trigger
BEFORE DELETE ON project_member
FOR EACH ROW
EXECUTE FUNCTION handle_coordinator_exit();



--TRIGGER07: A user cannot be assigned the same task more than once -> BR13
CREATE OR REPLACE FUNCTION check_account_assigned_once() RETURNS TRIGGER AS $$
BEGIN
   IF EXISTS (
      SELECT 1
      FROM account_task
      WHERE account = NEW.account AND task = NEW.task
   ) THEN
      RAISE EXCEPTION 'User is already assigned to this task';
   END IF;
   RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER check_account_assigned_once
   BEFORE INSERT ON account_task
   FOR EACH ROW
   EXECUTE PROCEDURE check_account_assigned_once();




--TRIGGER08: Notifications must be sent when a task is completed -> BR18
CREATE OR REPLACE FUNCTION notify_task_update() RETURNS TRIGGER AS $$
DECLARE
   notification_id INT;
   account INT;
   rec INT;
   event INT;
BEGIN
    IF NEW.finish_date IS NOT NULL AND OLD.finish_date IS NULL THEN
    FOR rec IN
    SELECT account_task.account
    FROM account_task
    WHERE task = NEW.id
        LOOP
            INSERT INTO project_event(account, task, event_type)
            VALUES (rec, NEW.id, 'Task_Completed')
                RETURNING id INTO event;

            INSERT INTO notification (type, create_date, viewed, emitted_to, project_event)
            VALUES ('Task_Completed', NEW.finish_date, FALSE, rec, event);

        END LOOP;
    END IF;
RETURN NEW;
END
$$ LANGUAGE plpgsql;

CREATE TRIGGER notify_task_update
    AFTER UPDATE ON task
    FOR EACH ROW
    EXECUTE PROCEDURE notify_task_update();



--TRIGGER09: Invitations can only be sent to users that currently are not project members ->BR19
CREATE OR REPLACE FUNCTION check_proj_member() RETURNS TRIGGER AS $BODY$
BEGIN
   IF EXISTS (SELECT 1 FROM project_member WHERE NEW.account = project_member.account AND NEW.project = project_member.project) THEN
       RAISE EXCEPTION 'User is already a project member';
END IF;
RETURN NEW;
END
$BODY$ LANGUAGE plpgsql;


CREATE TRIGGER check_proj_member
   BEFORE INSERT ON invitation
   FOR EACH ROW
   EXECUTE PROCEDURE check_proj_member();



--TRIGGER10: Notifications must be sent to all project members when the project coordinator changes. -> BR20
CREATE OR REPLACE FUNCTION notify_project_coordinator_change() RETURNS TRIGGER AS $$
DECLARE
notification_id INT;
   rec INT;


BEGIN
    IF EXISTS (
    SELECT 1
    FROM project_member
    WHERE account = NEW.project_coordinator_id
    AND project = NEW.id
    ) THEN
    IF OLD.project_coordinator_id IS DISTINCT FROM NEW.project_coordinator_id THEN
    FOR rec IN
    SELECT project_member.account FROM project_member WHERE project = NEW.id
        LOOP
            INSERT INTO notification (type, create_date, viewed, emitted_to, project)
            VALUES ('Coordinator_Change', CURRENT_TIMESTAMP, FALSE, rec, NEW.id);

        END LOOP;
    END IF;
RETURN NEW;
END IF;
  RAISE EXCEPTION 'Project coordinator is not member of project';
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER notify_project_coordinator_change
    BEFORE UPDATE OF project_coordinator_id ON project
    FOR EACH ROW
    EXECUTE PROCEDURE notify_project_coordinator_change();



--TRIGGER11: Notifications must be sent and a project event with event_type = 'Task_Assigned' must be created when a task is assigned to a project member. -> BR22
CREATE OR REPLACE FUNCTION notify_task_assigned() RETURNS TRIGGER AS $$
DECLARE
notification_id INT;
    event INT;
BEGIN
    IF NOT EXISTS(
    SELECT 1
    FROM account_task
    WHERE account = NEW.account
    AND task = NEW.task
    ) THEN

    INSERT INTO project_event(account, task, event_type)
    VALUES (NEW.account, NEW.task, 'Task_Assigned')
    RETURNING id INTO event;

INSERT INTO notification (type, create_date, viewed, emitted_to, project_event)
VALUES ('Assigned_Task', CURRENT_TIMESTAMP, FALSE, NEW.account, event);

END IF;
RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER notify_task_assigned
    BEFORE INSERT ON account_task
    FOR EACH ROW
    EXECUTE PROCEDURE notify_task_assigned();



--TRIGGER12: When an invitation is accepted, a notification must be sent to all current project members to inform them of the new member’s addition to the project. -> BR23
CREATE OR REPLACE FUNCTION notify_accepted_invitation() RETURNS TRIGGER AS $$
DECLARE
notification_id INT;
    rec INT;
BEGIN
FOR rec IN
SELECT project_member.account FROM project_member WHERE project = NEW.project
    LOOP
INSERT INTO notification (type, create_date, viewed, emitted_to, project)
VALUES ('Accepted_Invite', CURRENT_TIMESTAMP, FALSE, rec, NEW.project);
END LOOP;
INSERT INTO project_member (account, project) VALUES (NEW.account, NEW.project);
RETURN NEW;
END
$$ LANGUAGE plpgsql;


CREATE TRIGGER notify_accepted_invitation
    AFTER UPDATE OF accepted
    ON "invitation"
    FOR EACH ROW
    EXECUTE PROCEDURE notify_accepted_invitation();

-----------------------------------------
-- end
-----------------------------------------


-----------------------------------------
-- Populate the database
-----------------------------------------


INSERT INTO country (id, name) 
VALUES 
(1, 'United States'),
(2, 'Canada'),
(3, 'Portugal'),
(4, 'Spain'),
(5, 'France'),
(6, 'Brazil'),
(7, 'Italy'),
(8, 'Germany'),
(9, 'Australia'),
(10, 'Mexico');

SELECT SETVAL('country_id_seq', (SELECT MAX(id) FROM country) + 1);

INSERT INTO city (id, name, country)
VALUES 
(1, 'New York', 1),
(2, 'Los Angeles', 1),
(3, 'Chicago', 1), 
(4, 'Toronto', 2),
(5, 'Vancouver', 2),
(6, 'Lisbon', 3),
(7, 'Porto', 3),
(8, 'Coimbra', 3),
(9, 'Braga', 3),
(10, 'Funchal', 3),
(11, 'Madrid', 4),
(12, 'Barcelona', 4),
(13, 'Seville', 4),
(14, 'Paris', 5),
(15, 'Lyon', 5),
(16, 'Marseille', 5), 
(17, 'São Paulo', 6),
(18, 'Rio de Janeiro', 6),
(19, 'Brasília', 6),
(20, 'Rome', 7),
(21, 'Milan', 7),
(22, 'Berlin', 8),
(23, 'Munich', 8),
(24, 'Sydney', 9),
(25, 'Melbourne', 9),
(26, 'Mexico City', 10),
(27, 'Guadalajara', 10);

SELECT SETVAL('city_id_seq', (SELECT MAX(id) FROM city) + 1);

INSERT INTO account (id,username, password, name, email, workfield, city, blocked, admin, account_image_id)
VALUES
    (0, 'unknown_user', '$2y$10$sDG7/jtFTLrnUY3KVwXPzOBB5S50MmOZMpzeUNikh9rIZ9SWuTKWa', 'Unknown', 'unknown@example.com', NULL, NULL, false, false, NULL), -- Password: hashed_password_1
    (1, 'admin_alice', '$2y$10$4ZZyLt7L1lN.rsFXhiXdmOk1tbeYahNx887YIU99KNcCcnmvMVao2', 'Alice Smith', 'alice.smith@example.com', 'Software Developer', NULL, false, true, NULL), -- Password: hashed_password_1
    (2, 'adriana_almeida', '$2y$10$SlJHnh57wWgP3nzG3q.nJe8RxA53o5d9VYyAwEQAQgY3FtxBvYOfW', 'Adriana Almeida', 'adriana.almeida@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_2
    (3, 'bruno_aguiar', '$2y$10$9fC32elQagBGfuRYs8mzf.wBopVjanVZqsPXp4yv7xFGimxdkWdq.', 'Bruno Aguiar', 'bruno.aguiar@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_3
    (4, 'marta_silva', '$2y$10$H2ewvYnZalWlQ80hrT3ntuS4qVaRmi/0ZhPxCC49Zq5Pjxg9KzUka', 'Marta Silva', 'marta.silva@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_4
    (5, 'pedro_oliveira', '$2y$10$Nz7JO66Immiedb7SJK0YrOag1nrJMUq6kL5hbOdUdTkKzp9ZpRGVK', 'Pedro Gonçalo Oliveira', 'pedro.oliveira@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_5
    (6, 'marketing_user', '$2y$10$me6s8Uz7iq0E1KyMSEPpmeHoovtm12rM7k9Zcb4AFd1MosBZDeB/2', 'Bob Johnson', 'bob.johnson@example.com', 'Marketing Specialist', NULL, false, false, NULL), -- Password: hashed_password_6
    (7, 'tom_davis', '$2y$10$lOzdbZYZ3vz.CFIVvs8Zu.kvFAgpDHG5V9jJTRi5ik/7K36Jia3pi', 'Tom Davis', 'tom.davis@example.com', 'Task Manager', NULL, false, false, NULL), -- Password: hashed_password_7
    (8, 'jessica_turner', '$2y$10$bvo8jhK3bxcZWsvezc16.uDqNm3v.njGgCsr.ChHDT9f.HvmsT16C', 'Jessica Turner', 'jessica.turner@example.com', 'Marketing Specialist', NULL, false, false, NULL), -- Password: hashed_password_8
    (9, 'michael_green', '$2y$10$53ISNe9gZsapx9cxIYqMburf.5N4/VkdohJeU9/SJkO0pkKYpDW.S', 'Michael Green', 'michael.green@example.com', 'Content Creator', NULL, false, false, NULL), -- Password: hashed_password_9
    (10, 'emily_walker', '$2y$10$y.uOu58OX5h.xMcwHNW71.HYtXc/zuA2WEvv/p4xAKZRvzJgLnHIu', 'Emily Walker', 'emily.walker@example.com', 'Ad Placements Specialist', NULL, false, false, NULL), -- Password: hashed_password_10
    (11, 'dev_user', '$2y$10$1VycM8VwKoYZLsA8j8gI4e7l4oWujSKlc51IATMd9sflRxhkBqOuS', 'Charlie Brown', 'charlie.brown@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_11
    (12, 'daniel_king', '$2y$10$AxcRkeQrhRzvSIEj0kySMuATQdR54IYVfCOGKDkoDToHsOGGMidDS', 'Daniel King', 'daniel.king@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_12
    (13, 'olivia_clark', '$2y$10$82V3zShtHBOvGWqOYNReJOqUsOe7kZVo.GVtAdltimLWfEE4pmIA.', 'Olivia Clark', 'olivia.clark@example.com', 'QA Tester', NULL, false, false, NULL), -- Password: hashed_password_13
    (14, 'noah_wright', '$2y$10$gj5BI2BuJk8g4oJrpamhheYJqBV0CDdoBLC6kiWK4cMOm04FBRX46', 'Noah Wright', 'noah.wright@example.com', 'Backend Developer', NULL, false, false, NULL), -- Password: hashed_password_14
    (15, 'ava_scott', '$2y$10$bgolGf1bHK8qRgGQfRbGu.6YeDC/COyAcrpA0KKbFuhmREKvBBGo.', 'Ava Scott', 'ava.scott@example.com', 'Frontend Developer', NULL, false, false, NULL), -- Password: hashed_password_15
    (16, 'architecture_user', '$2y$10$zg2FjEpBO9XhCoxPlSnBrOAt/2BiHQ3tFAW.KKvSF.1CHhzP/g8sa', 'Eve White', 'eve.white@example.com', 'System Architect', NULL, false, false, NULL), -- Password: hashed_password16
    (17, 'lucas_perez', '$2y$10$1dFAOjPKhcFcEtMX3D7ayetip43W4d7eDaUYb6pFtYIJmZ8yYN/SS', 'Lucas Perez', 'lucas.perez@example.com', 'Deployment Specialist', NULL, false, false, NULL), -- Password: hashed_password_17
    (18, 'ethan_carter', '$2y$10$I6jabJbBEnnmjTHY9ymyOegnHTI6ZnG96t/c.Y7RDLFQhVT5cLBnm', 'Ethan Carter', 'ethan.carter@example.com', 'System Architect', NULL, false, false, NULL), -- Password: hashed_password_18
    (19, 'mia_robinson', '$2y$10$9s69051B.7TbI0gwLKmwI.CQMntkfrelFONWQIlRar4kYZ6SUf5P6', 'Mia Robinson', 'mia.robinson@example.com', 'Systems Designer', NULL, false, false, NULL), -- Password: hashed_password_19
    (20, 'samuel_harris', '$2y$10$l/n7zT910pEJFBR1tIGoJ..DKr4SYMY2PgWeDB3ElTJ3g9G0/xzku', 'Samuel Harris', 'samuel.harris@example.com', 'System Architect', NULL, false, false, NULL), -- Password: hashed_password_20
    (21, 'chloe_martinez', '$2y$10$SYCQ473PgaymiAxuKVKn5uAWUMGMfJD755RPeFgLbIFDPxMBZVnrO', 'Chloe Martinez', 'chloe.martinez@example.com', 'System Design Specialist', NULL, false, false, NULL), -- Password: hashed_password_21
    (22, 'henry_douglas', '$2y$10$SBgfY9OpBwi.45sxw/UMLeD9rKl9botWNIE1lmPQqStTSYD/8.omq', 'Henry Douglas', 'henry.douglas@example.com', 'Data Analyst', NULL, false, false, NULL), -- Password: hashed_password_22
    (23, 'sophia_lee', '$2y$10$wB71t7995BoT5/tXRbNTN.afipvvZ2.TSzME87k3cwLHq1fpgQPBu', 'Sophia Lee', 'sophia.lee@example.com', 'Business Analyst', NULL, false, false, NULL), -- Password: hashed_password_23
    (24, 'william_jones', '$2y$10$MTWVEIgdUyLyRFA4SSZ.PO9DUacHaxRScmMkbqgsWCoISFZZTU/nq', 'William Jones', 'william.jones@example.com', 'Software Developer', NULL, false, false, NULL), -- Password: hashed_password_24
    (25, 'amelia_moore', '$2y$10$wB71t7995BoT5/tXRbNTN.afipvvZ2.TSzME87k3cwLHq1fpgQPBu', 'Amelia Moore', 'amelia.moore@example.com', 'QA Engineer', NULL, false, false, NULL), -- Password: hashed_password_23
    (26, 'nathan_taylor', '$2y$10$MTWVEIgdUyLyRFA4SSZ.PO9DUacHaxRScmMkbqgsWCoISFZZTU/nq', 'Nathan Taylor', 'nathan.taylor@example.com', 'System Administrator', NULL, false, false, NULL); -- Password: hashed_password_24

SELECT SETVAL('account_id_seq', (SELECT MAX(id) FROM account) + 1);

INSERT INTO project (id,name, description, isPublic, archived, createDate, finishDate, project_coordinator_id)
VALUES
    (0,'Project Management System', 'A system to manage tasks for different projects including status tracking', false, false, CURRENT_DATE, NULL, 4),
    (1,'Marketing Campaign Project', 'A project to plan, design, and execute a marketing campaign', false, false, CURRENT_DATE, NULL, 6),
    (2,'Software Development Project', 'A project to design, develop, and deploy a software application', false, false, CURRENT_DATE, NULL, 10),
    (3,'System Architecture Design Project', 'A project to design the architecture and models for a new system', false, false, CURRENT_DATE, NULL, 15);

SELECT SETVAL('project_id_seq', (SELECT MAX(id) FROM project) + 1);

INSERT INTO project_member (account, project, is_favourite, forum_component, analytics_component, members_component, productivity_component)
VALUES
    (1, 0, true, 'None', 'None', 'None', 'None'),   -- Project 0: Admin User (Alice Smith)
    (2, 0, false, 'None', 'None', 'None', 'None'),  -- Adriana Almeida
    (3, 0, false, 'None', 'None', 'None', 'None'),  -- Bruno Aguiar
    (4, 0, true, 'None', 'None', 'None', 'None'),   -- Marta Silva
    (5, 0, false, 'None', 'None', 'None', 'None'),  -- Pedro Gonçalo Oliveira
    (6, 1, false, 'None', 'None', 'None', 'None'),  -- Project 1: Bob Johnson
    (7, 1, false, 'None', 'None', 'None', 'None'),  -- Tom Davis
    (8, 1, false, 'None', 'None', 'None', 'None'),  -- Jessica Turner
    (9, 1, false, 'None', 'None', 'None', 'None'),  -- Michael Green
    (10, 1, false, 'None', 'None', 'None', 'None'),  -- Emily Walker
    (11, 2, false, 'None', 'None', 'None', 'None'), -- Project 2: Charlie Brown
    (12, 2, false, 'None', 'None', 'None', 'None'), -- Daniel King
    (13, 2, false, 'None', 'None', 'None', 'None'), -- Olivia Clark
    (14, 2, false, 'None', 'None', 'None', 'None'), -- Noah Wright
    (16, 3, false, 'None', 'None', 'None', 'None'), -- Project 3: Eve White
    (17, 3, false, 'None', 'None', 'None', 'None'), -- Lucas Perez
    (18, 3, false, 'None', 'None', 'None', 'None'), -- Ethan Carter
    (19, 3, false, 'None', 'None', 'None', 'None'), -- Mia Robinson
    (20, 3, false, 'None', 'None', 'None', 'None'); -- Samuel Harris

INSERT INTO invitation (id,project, account, accepted)
VALUES
    (0,2, 15, false), -- Invitation for Ava Scott to Project 2
    (1,3, 21, false), -- Invitation for Chloe Martinez to Project 3
    (2,0, 21, false), -- Invitation for Chloe Martinez to Project 0
    (3, 1, 22, false), -- Invitation for Henry Douglas to Project 1
    (4, 1, 23, false), -- Invitation for Sophia Lee to Project 1
    (5, 2, 24, false), -- Invitation for William Jones to Project 2
    (6, 2, 25, false), -- Invitation for Amelia Moore to Project 2
    (7, 3, 26, false); -- Invitation for Nathan Taylor to Project 3

SELECT SETVAL('invitation_id_seq', (SELECT MAX(id) FROM invitation) + 1);

INSERT INTO task_table (id, name, project, position)
VALUES
    (0,'Deleted tasks', 0, 0),      -- Project 0
    (1,'To Do', 0, 1),     
    (2,'Assigned', 0, 2),   
    (3, 'In Progress', 0, 3),
    (4,'Completed', 0, 4), 
    (5,'Deleted tasks', 1, 0),      -- Project 1
    (6,'Initial Research', 1, 1),   
    (7,'Campaign Design', 1, 2),       
    (8,'Content Creation', 1, 3),     
    (9,'Ad Placements', 1, 4),    
    (10,'Social Media Push', 1, 5),    
    (11,'Analytics & Reporting', 1, 6), 
    (12,'Completed', 1, 7),   
    (13,'Deleted tasks', 2, 0),      -- Project 2
    (14,'Planning', 2, 1),      
    (15,'Design', 2, 2),  
    (16,'Development', 2, 3),    
    (17,'Testing', 2, 4),       
    (18,'Deployment', 2, 5),     
    (19,'Review', 2, 6),    
    (20,'Completed', 2, 7),  
    (21,'Deleted tasks', 3, 0),      -- Project 3
    (22,'To Do', 3, 1),            
    (23,'Assigned', 3, 2),        
    (24,'In Progress', 3, 3),     
    (25,'Waiting for Review', 3, 4),
    (26,'Pending Approval', 3, 5),
    (27,'Completed', 3, 6); 

SELECT SETVAL('task_table_id_seq', (SELECT MAX(id) FROM task_table) + 1);

INSERT INTO task (id, task_table, name, description, start_date, finish_date, priority, position)
VALUES
    -- Tasks for Project 0
    (0, 1, 'Implement High-Priority User Stories', 'Work on all user stories with high priority', '2024-11-25', NULL, 'High', 0), -- Project 0
    (1, 1, 'Project Setup and Initialization', 'Initialize the project with necessary tables, roles, and initial data', '2024-11-20', NULL, 'High', 1), -- Past start date
    (2, 2, 'Deliver EBD Artifact', 'Prepare and submit the EBD artifact as required', '2024-12-02', '2024-12-02', 'High', 0),
    (3, 2, 'Complete Artifact Checklist', 'Review and complete all required items on the artifact checklist.', '2024-11-28', NULL, 'High', 1), -- Past start date
    (4, 3, 'Creating SQL', 'Developing SQL statements for project database schema and data population', '2024-12-01', NULL, 'High', 1),
    (5, 3, 'Writing SQL Population Script', 'Develop SQL to populate tables with initial data', '2024-11-25', NULL, 'High', 0),
    (6, 3, 'Implementing Triggers', 'Define and create triggers to enforce business rules', '2024-11-29', NULL, 'High', 3),
    (7, 3, 'Review Business Requirements', 'Analyze requirements and confirm they match implementation goals', '2024-12-02', NULL, 'High', 2), -- Past start date
    (8, 3, 'Configuring Transactions', 'Setting up transactions with appropriate isolation levels', '2024-11-05', NULL, 'High', 4),
    (9, 4, 'User Story Implementation', 'Complete implementation of high-priority user stories', '2024-12-01', NULL, 'High', 0),
    (10, 4, 'Design Wireframes', 'Develop wireframes for application UI based on requirements', '2024-12-01', '2024-12-01', 'High', 1), -- Past start date
    (11, 4, 'UML Class Model', 'Design and document the UML class model', '2024-12-03', NULL, 'High', 2),
    (12, 4, 'Relational Model', 'Design and document the relational model', '2024-12-04', NULL, 'High', 3),
    -- Tasks for Project 1
    (13, 6, 'Conduct Initial Market Research', 'Research market trends and competitor analysis.', '2024-11-22', '2024-12-03', 'Medium', 0), -- Past start date
    (14, 7, 'Design Campaign Assets', 'Create visual and text assets for the campaign.', '2024-12-02', NULL, 'High', 0),
    (15, 8, 'Produce Content for Ads', 'Develop engaging content for ad placements.', '2024-12-03', NULL, 'High', 0),
    (16, 9, 'Secure Ad Placement Deals', 'Negotiate ad placements across platforms.', '2024-12-01', NULL, 'High', 0),
    (17, 10, 'Execute Social Media Campaign', 'Launch and monitor social media push.', '2024-12-02', NULL, 'High', 0),
    (18, 11, 'Analyze Campaign Performance', 'Track and report campaign analytics.', '2024-12-04', NULL, 'High', 0),
    -- Tasks for Project 2
    (19, 14, 'Define Project Scope', 'Outline project objectives and deliverables.', '2024-11-20', '2024-11-28', 'High', 0), -- Past start date
    (20, 15, 'Create Initial Design Mockups', 'Develop early design mockups for feedback.', '2024-12-02', NULL, 'Medium', 0),
    (21, 16, 'Develop Core Features', 'Implement core functionalities.', '2024-12-01', NULL, 'High', 0),
    (22, 17, 'Perform Unit Testing', 'Test individual components for errors.', '2024-12-03', NULL, 'High', 0),
    (23, 18, 'Deploy to Staging Environment', 'Prepare project for staging deployment.', '2024-12-04', NULL, 'High', 0),
    (24, 19, 'Gather Stakeholder Feedback', 'Review project with stakeholders for adjustments.', '2024-12-04', NULL, 'Medium', 0),
    -- Tasks for Project 3
    (25, 22, 'Gather Initial Requirements', 'Collect requirements from key stakeholders.', '2024-11-21', '2024-11-29', 'High', 0), -- Past start date
    (26, 23, 'Assign Development Tasks', 'Distribute tasks to development team.', '2024-12-02', NULL, 'Medium', 0),
    (27, 24, 'Track Progress', 'Monitor progress on assigned tasks.', '2024-12-03', NULL, 'Medium', 0),
    (28, 25, 'Review Task Completion', 'Ensure tasks meet quality standards.', '2024-12-04', NULL, 'High', 0),
    (29, 26, 'Approval Meeting', 'Hold a meeting to approve project milestones.', '2024-11-28', '2024-11-28', 'High', 0); -- Past finish date

SELECT SETVAL('task_id_seq', (SELECT MAX(id) FROM task) + 1);

INSERT INTO account_task (account, task) 
VALUES 
    -- Project 0
    (1, 0),  -- Alice Smith assigned to "Implement High-Priority User Stories" 
    (2, 1),  -- Adriana Almeida assigned to "Project Setup and Initialization" 
    (3, 2),  -- Bruno Aguiar assigned to "Deliver EBD Artifact" 
    (4, 3),  -- Marta Silva assigned to "Complete Artifact Checklist" 
    (1, 4),  -- Alice Smith assigned to "Creating SQL" 
    (2, 8),  -- Adriana Almeida assigned to "Configuring Transactions"
    (3, 10), -- Bruno Aguiar assigned to "Design Wireframes" 
    (4, 12), -- Marta Silva assigned to "UML Class Model" 
    (5, 12), -- Pedro Oliveira assigned to "User Story Implementation"
    -- Project 1
    (6, 13),   -- Bob Johnson assigned to "Conduct Initial Market Research" 
    (7, 14),   -- Tom Davis assigned to "Design Campaign Assets"
    (8, 15),   -- Jessica Turner assigned to "Produce Content for Ads"
    (9, 16),   -- Michael Green assigned to "Secure Ad Placement Deals"
    (10, 17),   -- Emily Walker assigned to "Execute Social Media Campaign"
    (6, 18),   -- Bob Johnson assigned to "Analyze Campaign Performance"
    -- Project 2 
    (11, 19),  -- Charlie Brown assigned to "Define Project Scope"
    (12, 20),  -- Daniel King assigned to "Create Initial Design Mockups"
    (13, 21),  -- Olivia Clark assigned to "Develop Core Features"
    (14, 22),  -- Noah Wright assigned to "Perform Unit Testing"
    (11, 23),  -- Charlie Brown assigned to "Deploy to Staging Environment"
    (12, 24),  -- Daniel King assigned to "Gather Stakeholder Feedback"
    -- Project 3 
    (16, 25),  -- Eve White assigned to "Gather Initial Requirements"
    (17, 26),  -- Lucas Perez assigned to "Assign Development Tasks"
    (18, 27),  -- Ethan Carter assigned to "Track Progress"
    (19, 28),  -- Mia Robinson assigned to "Review Task Completion"
    (20, 29);  -- Samuel Harris assigned to "Approval Meeting"

INSERT INTO comment (id, account, content, create_date, task)
VALUES
    (0, 1, 'Initial discussion on requirements for user stories.', '2024-11-26 09:15:00', 0),  -- Alice Smith on task 0 in Project 0
    (1, 2, 'Setup is complete. Ready for the next steps.', '2024-12-05 14:30:00', 1),          -- Adriana Almeida on task 1 in Project 0
    (2, 4, 'Checklist is being updated as requested.', '2024-12-03 11:45:00', 3),             -- Marta Silva on task 3 in Project 0
    (3, 6, 'Campaign design draft is under review.', '2024-11-30 16:20:00', 5),               -- Bob Johnson on task 5 in Project 1
    (4, 8, 'Content creation is progressing well.', '2024-11-26 10:05:00', 6),                -- Jessica Turner on task 6 in Project 1
    (5, 11, 'Wireframes for the main modules are ready.', '2024-12-05 13:40:00', 10),         -- Charlie Brown on task 10 in Project 2
    (6, 16, 'UML diagrams completed for the main classes.', '2024-12-02 17:15:00', 12);       -- Eve White on task 12 in Project 3


SELECT SETVAL('comment_id_seq', (SELECT MAX(id) FROM comment) + 1);

INSERT INTO forum_message (id, account, project, content, create_date)
VALUES 
    (0, 1, 0, 'Welcome to the Project Management System! Let’s get started!', CURRENT_TIMESTAMP), -- Alice Smith in Project 0
    (1, 2, 0, 'Looking forward to working with you all on this project.', CURRENT_TIMESTAMP),      -- Adriana Almeida in Project 0
    (2, 6, 1, 'The campaign project is shaping up nicely.', CURRENT_TIMESTAMP),                    -- Bob Johnson in Project 1
    (3, 9, 1, 'Ads are ready to be placed. Waiting for approvals.', CURRENT_TIMESTAMP),            -- Michael Green in Project 1
    (4, 11, 2, 'Please review the wireframes I uploaded.', CURRENT_TIMESTAMP),                     -- Charlie Brown in Project 2
    (5, 16, 3, 'Architecture design phase is almost complete.', CURRENT_TIMESTAMP);                -- Eve White in Project 3

SELECT SETVAL('forum_message_id_seq', (SELECT MAX(id) FROM forum_message) + 1);

INSERT INTO project_event (account, task, time, event_type)
VALUES
    -- Project 0
    (2, 1, '2024-11-20 09:00:00', 'Task_Completed'),  -- Task: Project Setup and Initialization
    (3, 3, '2024-11-28 10:30:00', 'Task_Completed'),  -- Task: Complete Artifact Checklist
    (5, 7, '2024-12-02 14:00:00', 'Task_Completed'),  -- Task: Review Business Requirements
    (4, 10, '2024-12-01 16:15:00', 'Task_Completed'), -- Task: Design Wireframes
    -- Project 1
    (7, 13, '2024-12-03 08:45:00', 'Task_Completed'), -- Task: Conduct Initial Market Research
    -- Project 2
    (14, 19, '2024-11-28 11:00:00', 'Task_Completed'), -- Task: Define Project Scope
    -- Project 3
    (18, 25, '2024-11-29 13:30:00', 'Task_Completed'), -- Task: Gather Initial Requirements
    (20, 29, '2024-11-28 15:00:00', 'Task_Completed'); -- Task: Approval Meeting


-----------------------------------------
-- end
-----------------------------------------
