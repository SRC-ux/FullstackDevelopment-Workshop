CREATE TABLE course_levels (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE courses (
    coursesID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Title VARCHAR(150) NOT NULL,
    Description TEXT NOT NULL,
    Image VARCHAR(255),
    ALT VARCHAR (255),
    LevelID INT NOT NULL,
    Lenght INT NOT NULL,
     FOREIGN KEY (LevelID)
    REFERENCES course_levels(LevelID)
);


CREATE TABLE course_topics (
    TopicID INT AUTO_INCREMENT PRIMARY KEY,
    coursesID INT NOT NULL,
    TopicName VARCHAR(150) NOT NULL,

    FOREIGN KEY (coursesID) REFERENCES courses(coursesID)
    ON DELETE CASCADE
);

CREATE TABLE learning_resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    coursesID INT NOT NULL,
    ResourceTitle VARCHAR(150) NOT NULL,
    ResourceURL VARCHAR(500) NOT NULL,
    ResourceType VARCHAR(50),

    FOREIGN KEY (coursesID)
    REFERENCES courses(coursesID)
    ON DELETE CASCADE
) ENGINE=InnoDB;

/*Inserting Values*/

INSERT INTO course_levels (LevelName)
VALUES
('Beginner'),
('Intermediate'),
('Advanced');

INSERT INTO courses
(Name, Title, Description, Image, ALT, LevelID, Lenght)
VALUES
(
    'Machine Learning',
    'Machine Learning Course',
    'Machine Learning allows computers to learn from data and make predictions.',
    'Assest/Machine-learning.jpg',
    'Machine learning and artificial intelligence illustration',
    1,
    6
),
(
    'Object Oriented Programming',
    'Object Oriented Programming',
    'OOP is a programming approach based on objects and classes.',
    'Assest/OOP.jpg',
    'Object oriented programming code illustration',
    2,
    5
),
(
    'Artificial Intelligence',
    'Concept of Artificial Intelligence',
    'AI enables machines to perform tasks that normally require human intelligence.',
    'Assest/AI.jpg',
    'Artificial intelligence technology illustration',
    1,
    4
),
(
    'UI/UX Design',
    'UI/UX Design Course',
    'UI/UX Design focuses on creating attractive and user-friendly digital experiences.',
    'Assest/UIUX.jpg',
    'UI and UX design interface illustration',
    1,
    4
);



INSERT INTO course_topics (coursesID, TopicName)
VALUES
#Machine Learning (coursesID = 1)
(1, 'Introduction to Machine Learning'),
(1, 'Supervised Learning'),
(1, 'Unsupervised Learning'),
(1, 'Machine Learning Applications'),

#Object Oriented Programming (coursesID = 2)
(2, 'Classes and Objects'),
(2, 'Inheritance'),
(2, 'Polymorphism'),
(2, 'Encapsulation and Abstraction'),

#Artificial Intelligence (coursesID = 3)
(3, 'Introduction to AI'),
(3, 'Types of Artificial Intelligence'),
(3, 'AI in Daily Life'),
(3, 'Future of AI'),

#UI/UX Design (coursesID = 4)
(4, 'Introduction to UI and UX'),
(4, 'Wireframing and Prototyping'),
(4, 'Figma Basics'),
(4, 'User Research');





INSERT INTO learning_resources
(coursesID, ResourceTitle, ResourceURL, ResourceType)
VALUES
(1, 'W3Schools Machine Learning',
'https://www.w3schools.com/python/python_ml_getting_started.asp',
'Tutorial'),

(2, 'W3Schools Java OOP',
'https://www.w3schools.com/java/java_oop.asp',
'Tutorial'),

(3, 'IBM Artificial Intelligence',
'https://www.ibm.com/think/topics/artificial-intelligence',
'Article'),

(4, 'Figma Resource Library',
'https://www.figma.com/resource-library/',
'Documentation');



#JOINTS

#Inner joint
SELECT
    courses.Title,
    learning_resources.ResourceTitle,
    learning_resources.ResourceURL
FROM courses
INNER JOIN learning_resources
ON courses.coursesID = learning_resources.coursesID;


#Outer joint

SELECT
    courses.Title,
    learning_resources.ResourceTitle,
    learning_resources.ResourceURL
FROM courses
LEFT JOIN learning_resources
ON courses.coursesID = learning_resources.coursesID;



#VIEW

CREATE OR REPLACE VIEW course_resource_view AS
SELECT
    courses.coursesID,
    courses.Title AS CourseName,
    course_levels.LevelName,
    courses.Lenght,
    learning_resources.ResourceTitle,
    learning_resources.ResourceURL
FROM courses
INNER JOIN course_levels
ON courses.LevelID = course_levels.LevelID
LEFT JOIN learning_resources
ON courses.coursesID = learning_resources.coursesID;



# Use Aggregation and GROUP BY
SELECT
    courses.Title,
    COUNT(course_topics.TopicID) AS TotalTopics
FROM courses
LEFT JOIN course_topics
ON courses.coursesID = course_topics.coursesID
GROUP BY courses.coursesID, courses.Title;



#CTE (Common Table Expression)

WITH CourseTopicCounts AS (
    SELECT
        courses.coursesID,
        courses.Title,
        COUNT(course_topics.TopicID) AS TotalTopics
    FROM courses
    LEFT JOIN course_topics
    ON courses.coursesID = course_topics.coursesID
    GROUP BY courses.coursesID, courses.Title
)
SELECT *
FROM CourseTopicCounts
ORDER BY TotalTopics DESC;