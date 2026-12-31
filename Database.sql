
-- 1. Tạo Database 
IF DB_ID(N'class_scheduling_db') IS NULL
BEGIN
    CREATE DATABASE class_scheduling_db;
END;
GO
USE class_scheduling_db;
GO
-- Xóa bảng theo thứ tự ngược khóa ngoại để re-run sạch sẽ
DROP TABLE IF EXISTS workload_reports;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS teaching_assignments;
DROP TABLE IF EXISTS class_sections;
DROP TABLE IF EXISTS classrooms;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS lecturers;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS time_slots;
GO