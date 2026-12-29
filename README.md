# moodle-aws-high-availability
Self-healing Moodle on AWS, built with Terraform


# Self-healing Moodle on AWS

## Problem

When Moodle runs on one server, that server is a single point of failure. If it dies, students lose access to courses and quizzes until someone repairs it. If it was set up by hand, rebuilding it is slow and easy to get wrong.

## What this project proves

Moodle will keep serving logged-in users when one application server dies, and the whole platform will be rebuilt from code. I will measure recovery time, failed requests, database restore time, full rebuild time and total cost. Failed tests will be published too.

## Planned architecture

| AWS service | Job |
| --- | --- |
| VPC across two zones | Keeps the servers and database on private subnets |
| Application Load Balancer | Handles HTTPS and sends traffic only to healthy servers |
| EC2 Auto Scaling | Runs two Moodle servers and replaces one that fails |
| RDS for MySQL | Stores Moodle's data and login sessions |
| EFS | Shares uploaded files between the servers |
| NAT instance | Gives private servers outbound internet access at low cost |
| S3 gateway endpoint | Gives private access to S3 at no extra charge |
| Parameter Store | Holds configuration and encrypted secrets |
| CloudWatch | Collects metrics and raises alarms |

Terraform will create everything, and GitHub Actions will deploy it without stored AWS keys.

## Known limits

- The database will run in one zone. If it fails, Moodle will be down until the database is recovered or restored.
- There will be one NAT instance. If it fails, the servers will lose outbound internet access.
- The platform will run in one AWS region, so it will not survive a regional outage.
- It will use fake data only and will be destroyed after each test session.

These are deliberate choices to keep costs low.

## Status

In progress. The repository is set up, and running Moodle locally with Docker Compose is next. Nothing has been deployed to AWS yet.

## Use of AI

I use Claude to plan the work, explain concepts, draft documentation and review my code. It drafted this README. I write the first version of the code, run every command and make the final decisions.
