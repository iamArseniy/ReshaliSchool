-- Table: public.user

-- DROP TABLE IF EXISTS public."user";

CREATE TABLE IF NOT EXISTS public."users"
(
    id integer NOT NULL DEFAULT nextval('user_id_seq'::regclass),
    first_name character varying(100) COLLATE pg_catalog."default" NOT NULL,
    second_name character varying(100) COLLATE pg_catalog."default" NOT NULL,
    age integer,
    job text COLLATE pg_catalog."default",
    email text COLLATE pg_catalog."default",
    CONSTRAINT user_pkey PRIMARY KEY (id)
    )

    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."users"
    OWNER to postgres;

--my script
CREATE TABLE IF NOT EXISTS public."clients"
(
    id serial PRIMARY KEY,
    first_name character varying(100) NOT NULL,
    second_name character varying(100) NOT NULL,
    email text,
    user_password text
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."clients"
    OWNER to postgres;


CREATE TABLE IF NOT EXISTS public."subject"
(
    subject_id serial PRIMARY KEY,
    subject_name character varying(100) NOT NULL,
    description character varying(100) NOT NULL,
    image text
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."subject"
    OWNER to postgres;


CREATE TABLE IF NOT EXISTS public."course"
(
    course_id serial PRIMARY KEY,
    course_name character varying(100) NOT NULL,
    description text,
    subject_id integer REFERENCES public."subject" (subject_id) ON DELETE CASCADE
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."course"
    OWNER to postgres;


CREATE TABLE IF NOT EXISTS public."lesson"
(
    lesson_id serial PRIMARY KEY,
    lesson_name character varying(100) NOT NULL,
    description character varying(100) NOT NULL,
    course_id integer REFERENCES public."course" (course_id) ON DELETE CASCADE
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."lesson"
    OWNER to postgres;

CREATE TABLE IF NOT EXISTS public."question"
(
    question_id serial PRIMARY KEY,
    question_name character varying(100) NOT NULL,
    question character varying(100) NOT NULL,
    solution text,
    answer text
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."question"
    OWNER to postgres;


CREATE TABLE IF NOT EXISTS public."client_course"
(
    client_course_id serial PRIMARY KEY,
    client_id integer REFERENCES public."clients" (id) ON DELETE CASCADE,
    course_id integer REFERENCES public."course" (course_id) ON DELETE CASCADE
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."client_course"
    OWNER to postgres;


CREATE TABLE IF NOT EXISTS public."lesson_question"
(
    lesson_question_id serial PRIMARY KEY,
    lesson_id integer REFERENCES public."lesson" (lesson_id) ON DELETE CASCADE,
    question_id integer REFERENCES public."question" (question_id) ON DELETE CASCADE
    )
    TABLESPACE pg_default;

ALTER TABLE IF EXISTS public."lesson_question"
    OWNER to postgres;