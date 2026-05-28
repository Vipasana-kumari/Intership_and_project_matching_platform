<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Listing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Companies
        $companies = [
            User::create(['name' => 'Google', 'email' => 'hr@google.com', 'password' => Hash::make('password'), 'role' => 'company']),
            User::create(['name' => 'Meta', 'email' => 'careers@meta.com', 'password' => Hash::make('password'), 'role' => 'company']),
            User::create(['name' => 'Apple', 'email' => 'jobs@apple.com', 'password' => Hash::make('password'), 'role' => 'company']),
            User::create(['name' => 'Amazon', 'email' => 'hiring@amazon.com', 'password' => Hash::make('password'), 'role' => 'company']),
            User::create(['name' => 'Netflix', 'email' => 'talent@netflix.com', 'password' => Hash::make('password'), 'role' => 'company']),
        ];

        // Create Students
        $student = User::create([
            'name' => 'John Doe',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create Listings
        Listing::create([
            'company_id' => $companies[0]->id, // Google
            'title' => 'Software Engineering Intern',
            'description' => 'Join our team to build scalable software solutions. You will work with cutting-edge technologies and learn from industry experts.',
            'type' => 'internship',
            'location' => 'Bangalore, India',
            'requirements' => '- Strong understanding of Data Structures and Algorithms
- Proficiency in Python, Java, or C++
- Currently pursuing a degree in Computer Science',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[0]->id, // Google
            'title' => 'Data Science Project',
            'description' => 'Analyze large datasets to extract meaningful insights. This is a 3-month project focused on machine learning models.',
            'type' => 'project',
            'location' => 'Hyderabad, India',
            'requirements' => '- Experience with pandas, numpy, scikit-learn
- Good knowledge of statistics',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[1]->id, // Meta
            'title' => 'Frontend React Developer Intern',
            'description' => 'Help us build the next generation of social interfaces using React and modern CSS.',
            'type' => 'internship',
            'location' => 'Remote',
            'requirements' => '- React and JavaScript experience
- Understanding of state management',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[1]->id, // Meta
            'title' => 'Backend API Architecture Project',
            'description' => 'Design and implement a scalable REST API using Node.js or PHP.',
            'type' => 'project',
            'location' => 'Remote',
            'requirements' => '- Backend development experience
- Knowledge of RESTful principles',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[2]->id, // Apple
            'title' => 'iOS App Development Intern',
            'description' => 'Work closely with our mobile engineers to build and optimize iOS applications in Swift.',
            'type' => 'internship',
            'location' => 'Bangalore, India',
            'requirements' => '- Experience with Swift and Xcode
- Passion for Apple design guidelines',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[3]->id, // Amazon
            'title' => 'Cloud Infrastructure Project',
            'description' => 'Help design a serverless architecture using AWS Lambda and API Gateway for a new internal tool.',
            'type' => 'project',
            'location' => 'Hyderabad, India',
            'requirements' => '- Familiarity with AWS services
- Knowledge of infrastructure as code',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[4]->id, // Netflix
            'title' => 'UI/UX Design Intern',
            'description' => 'Assist in designing intuitive and accessible user interfaces for our streaming platform.',
            'type' => 'internship',
            'location' => 'Remote',
            'requirements' => '- Portfolio of design projects
- Proficiency in Figma',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[4]->id, // Netflix
            'title' => 'Video Encoding Optimization Project',
            'description' => 'Research and implement new algorithms for optimizing video compression and streaming delivery.',
            'type' => 'project',
            'location' => 'Remote',
            'requirements' => '- C/C++ experience
- Understanding of video codecs (H.264, HEVC)',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[2]->id, // Apple
            'title' => 'Machine Learning Engineer Intern',
            'description' => 'Contribute to the core ML models that power Siri and on-device intelligence.',
            'type' => 'internship',
            'location' => 'Hyderabad, India',
            'requirements' => '- Strong ML/AI background
- Experience with PyTorch or TensorFlow
- C++ or Swift knowledge',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[3]->id, // Amazon
            'title' => 'Logistics Optimization Project',
            'description' => 'Develop an algorithm to optimize last-mile delivery routes using graph theory.',
            'type' => 'project',
            'location' => 'Gurgaon, India',
            'requirements' => '- Advanced algorithms knowledge
- Python programming
- Experience with mapping APIs',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[4]->id, // Netflix
            'title' => 'Marketing Strategy Intern',
            'description' => 'Assist our global marketing team in planning and executing campaigns for upcoming original series releases.',
            'type' => 'internship',
            'location' => 'Mumbai, India',
            'requirements' => '- Pursuing a degree in Marketing or Business Administration
- Creative thinking and trend analysis
- Excellent written communication',
            'status' => 'open',
        ]);

        Listing::create([
            'company_id' => $companies[2]->id, // Apple
            'title' => 'Retail Management Project',
            'description' => 'Work with Apple Retail leadership to design a new in-store customer journey and training module.',
            'type' => 'project',
            'location' => 'Bangalore, India',
            'requirements' => '- Experience in retail or customer service management
- Leadership skills
- Passion for Apple products',
            'status' => 'open',
        ]);

        // EXTRA LISTINGS TO DEMONSTRATE PAGINATION AND SEARCH (React, Node, etc.)
        $roles = [
            ['title' => 'React Frontend Intern', 'type' => 'internship', 'req' => 'React, Redux, Tailwind', 'comp' => 0],
            ['title' => 'Node.js Backend Developer', 'type' => 'internship', 'req' => 'Node.js, Express, MongoDB', 'comp' => 1],
            ['title' => 'Fullstack Software Management', 'type' => 'project', 'req' => 'React, Node, Agile', 'comp' => 2],
            ['title' => 'Cloud Architecture Intern', 'type' => 'internship', 'req' => 'AWS, Terraform', 'comp' => 3],
            ['title' => 'Data Engineering Project', 'type' => 'project', 'req' => 'Python, Spark, SQL', 'comp' => 4],
            ['title' => 'Vue.js UI/UX Intern', 'type' => 'internship', 'req' => 'Vue, Figma, CSS', 'comp' => 0],
            ['title' => 'Cybersecurity Project', 'type' => 'project', 'req' => 'Network Security, Pen Testing', 'comp' => 1],
            ['title' => 'Mobile App Intern (React Native)', 'type' => 'internship', 'req' => 'React Native, iOS/Android', 'comp' => 2],
            ['title' => 'DevOps Engineering Project', 'type' => 'project', 'req' => 'Docker, Kubernetes, CI/CD', 'comp' => 3],
            ['title' => 'Software Quality Assurance Intern', 'type' => 'internship', 'req' => 'Testing, Selenium, Cypress', 'comp' => 4],
        ];

        foreach($roles as $i => $role) {
            Listing::create([
                'company_id' => $companies[$role['comp']]->id,
                'title' => $role['title'],
                'description' => 'Join our team to work on cutting-edge technologies and deliver high impact solutions.',
                'type' => $role['type'],
                'location' => 'Remote',
                'requirements' => '- Must have experience in: ' . $role['req'],
                'status' => 'open',
            ]);
        }
    }
}
