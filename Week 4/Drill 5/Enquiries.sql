CREATE TABLE workout.enquiries (
  id         VARCHAR(50)  PRIMARY KEY,
  name       VARCHAR(100),
  email      VARCHAR(100),
  phone      VARCHAR(20),
  service    VARCHAR(100),
  budget     VARCHAR(50),
  message    TEXT,
  status     VARCHAR(20),
  created_at DATETIME
);
SELECT * FROM workout.enquiries;
                                                             