<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Branch;

class InstituteCourseSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(
            ['code' => 'HQ-001'],
            [
                'name'         => 'Creatix Institute HQ Campus',
                'city'         => 'Bangalore',
                'state'        => 'Karnataka',
                'country'      => 'India',
                'address'      => 'Creatix Tech Tower, Outer Ring Road, Tech Corridor, Bangalore',
                'phone'        => '+91 80 4920 1800',
                'email'        => 'admissions@creatix.institute',
                'manager_name' => 'Dr. Rajesh Sharma, Ph.D.',
                'is_active'    => true,
            ]
        );

        $coursesData = [
            [
                'name'            => 'Full-Stack MERN & Next.js Architecture with GenAI',
                'code'            => 'FS-NEXT-01',
                'category'        => 'Software Engineering',
                'duration_months' => 6,
                'total_hours'     => 240,
                'fee_amount'      => 48000,
                'mode'            => 'hybrid',
                'description'     => 'Master modern full-stack web development from scratch to production with React 19, Next.js 15, Node.js, Express, MongoDB, TypeScript, Redis, Docker, and AI-driven workflow integrations.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Modern JavaScript ES6+, TypeScript & DOM Mastery',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Async/Await & Event Loop Deep Dive', 'TypeScript Types, Generics & Utility Types', 'Functional Programming & Clean Code', 'Modern Tooling: Vite, ESLint, Prettier'],
                        'lab'           => 'Build a Real-Time Kanban Board with TypeScript & LocalStorage'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'React 19 & Next.js 15 App Router Architecture',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Server Components vs Client Components', 'State Management (Zustand & React Query)', 'Server Actions, Streaming SSR & Suspense', 'TailwindCSS & Framer Motion UI Design'],
                        'lab'           => 'High-Performance SaaS Dashboard with Real-Time Analytics'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Backend Microservices with Node.js, Express & MongoDB',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['REST & GraphQL API Engineering', 'MongoDB Aggregation Pipelines & Mongoose ORM', 'JWT, OAuth2 & Role-Based Access Control', 'Redis Caching & Pub/Sub Queues'],
                        'lab'           => 'Multi-tenant E-Commerce Microservices Engine'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'DevOps, Cloud Deployment & GenAI Integration',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Docker Containerization & CI/CD Pipelines', 'AWS Deployment (ECS, S3, CloudFront)', 'LLM Integration with LangChain & OpenAI API', 'Performance Audits & Security Hardening'],
                        'lab'           => 'Enterprise Production Deployment with AI Assistant'
                    ],
                    [
                        'module_number' => 5,
                        'title'         => 'Capstone Industry Project & Placement Prep',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['1:1 Code Reviews with Staff Engineers', 'System Design & Scalability Interviews', 'DSA & LeetCode Patterns Mastery', 'Resume Building & Mock Technical Rounds'],
                        'lab'           => 'Full-Scale Production Capstone Project Defense'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.95,
                    'reviews_count'      => 428,
                    'enrolled_count'     => 1450,
                    'level'              => 'Beginner to Advanced',
                    'badge'              => 'Bestseller 🔥',
                    'trending'           => true,
                    'projects_count'     => 8,
                    'emi_amount'         => 4200,
                    'instructor_name'    => 'Vikramaditya Verma',
                    'instructor_role'    => 'Ex-Senior Staff Architect @ Microsoft',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => '14+ years building massive scale distributed systems at Microsoft and Amazon. Mentored 3,000+ engineers into FAANG and tier-1 product unicorns.',
                    'skills'             => ['React 19', 'Next.js 15', 'TypeScript', 'Node.js', 'MongoDB', 'PostgreSQL', 'Docker', 'AWS', 'Redis', 'TailwindCSS'],
                    'tools'              => ['VS Code', 'GitHub Actions', 'Postman', 'Docker Desktop', 'MongoDB Compass', 'AWS Console'],
                    'highlights'         => [
                        'Guaranteed 100% Placement Assurance with 180+ Partners',
                        '8 Real-World Industry Capstones with Live AWS Deployment',
                        '1:1 Weekly Code Reviews & Mentorship Sessions',
                        'Free Lifetime Access to Creatix AI LMS & Lab Sandboxes'
                    ],
                    'prerequisites'      => 'Basic understanding of computer basics and problem solving logic. No prior coding experience required.',
                    'next_batch_date'    => 'September 1, 2026',
                    'seats_left'         => 6,
                ]
            ],
            [
                'name'            => 'Artificial Intelligence, Machine Learning & Deep Learning Specialization',
                'code'            => 'AI-ML-02',
                'category'        => 'AI & Data Science',
                'duration_months' => 7,
                'total_hours'     => 280,
                'fee_amount'      => 58000,
                'mode'            => 'online',
                'description'     => 'An industry-accredited program covering Python, Applied Statistics, Scikit-Learn, PyTorch, Deep Neural Networks, Computer Vision, NLP, Transformers, LLMs, and RAG Architecture.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1677442136019-21780efad99a?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Applied Python, Linear Algebra & Probability for AI',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['NumPy, Pandas, Vectorized Computing', 'Multivariable Calculus & Gradient Descent', 'Bayesian Probability & Hypothesis Testing', 'Exploratory Data Analysis & Seaborn/Plotly'],
                        'lab'           => 'Financial Market Predictive Analytics & EDA Engine'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Classical Machine Learning Algorithms & Optimization',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Regression, Decision Trees, Random Forests, XGBoost', 'SVMs, Clustering (K-Means, DBSCAN), PCA', 'Cross Validation, Feature Engineering & Hyperparameter Tuning', 'Model Evaluation Metrics (ROC-AUC, Precision/Recall)'],
                        'lab'           => 'Customer Churn & Fraud Detection System with 99.2% Accuracy'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Deep Learning with PyTorch & Neural Networks',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Backpropagation & Computational Graphs', 'Convolutional Neural Networks (CNNs) & ResNet', 'Recurrent Neural Networks (RNNs, LSTMs, GRUs)', 'Transfer Learning & GPU Optimization'],
                        'lab'           => 'Medical Imaging Tumor Classification via CNNs'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Transformers, Large Language Models (LLMs) & Generative AI',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Self-Attention & Transformer Architecture', 'Fine-Tuning Llama 3 & Mistral using LoRA/QLoRA', 'Vector Databases (Pinecone, Qdrant, ChromaDB)', 'Retrieval-Augmented Generation (RAG) Systems'],
                        'lab'           => 'Enterprise Doc-Search & Q&A RAG Pipeline with LangChain'
                    ],
                    [
                        'module_number' => 5,
                        'title'         => 'MLOps, Production Model Serving & Capstone',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['MLflow & Experiment Tracking', 'FastAPI & Triton Inference Server', 'Docker & Kubernetes Model Deployment', 'Model Monitoring & Drift Detection'],
                        'lab'           => 'Production-Grade Multimodal AI Application on Cloud'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.98,
                    'reviews_count'      => 380,
                    'enrolled_count'     => 920,
                    'level'              => 'Intermediate to Advanced',
                    'badge'              => 'Top Rated ⭐',
                    'trending'           => true,
                    'projects_count'     => 10,
                    'emi_amount'         => 4999,
                    'instructor_name'    => 'Dr. Ananya Ray, Ph.D.',
                    'instructor_role'    => 'AI Research Scientist @ Google DeepMind Alum',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => 'Ph.D. in Computer Vision & Neural Systems from IISc. 11+ papers in NeurIPS & CVPR. AI Consultant for Fortune 50 enterprises.',
                    'skills'             => ['Python', 'PyTorch', 'TensorFlow', 'Scikit-Learn', 'Transformers', 'LangChain', 'Pinecone', 'MLflow', 'Docker', 'FastAPI'],
                    'tools'              => ['JupyterLab', 'Google Colab Pro', 'Hugging Face', 'Weights & Biases', 'AWS SageMaker', 'PyTorch Profiler'],
                    'highlights'         => [
                        'Hands-on GPU Cloud Clusters provided for all Deep Learning labs',
                        'Master Generative AI, Fine-tuning & Production RAG Pipelines',
                        'Mentorship from ex-Google & Tier-1 AI Research Labs',
                        'Direct Interview Referrals to 70+ AI Product Startups'
                    ],
                    'prerequisites'      => 'Foundational mathematics (high school calculus) and basic Python programming experience.',
                    'next_batch_date'    => 'September 5, 2026',
                    'seats_left'         => 4,
                ]
            ],
            [
                'name'            => 'Enterprise Cloud Engineering, DevOps & Kubernetes Architecture',
                'code'            => 'CLOUD-DEV-03',
                'category'        => 'Cloud & DevOps',
                'duration_months' => 5,
                'total_hours'     => 200,
                'fee_amount'      => 45000,
                'mode'            => 'hybrid',
                'description'     => 'Become a Cloud DevOps Architect. Master AWS, Terraform (IaC), Docker, Kubernetes (EKS), Linux Kernel Internals, CI/CD with GitLab & Jenkins, Prometheus/Grafana Monitoring, and GitOps with ArgoCD.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Linux Systems Engineering, Bash & Networking',
                        'duration'      => '3 Weeks (30 Hours)',
                        'topics'        => ['Linux Core Internals, Namespaces & Cgroups', 'Advanced Bash Scripting & Automation', 'TCP/IP, DNS, SSL/TLS, HTTP/3 Networking', 'System Security & Hardening Standards'],
                        'lab'           => 'High-Availability Automated Linux Bastion Cluster'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'AWS Cloud Infrastructure Mastery',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['VPC Architecture, Subnets, Gateways & Transit VPCs', 'Compute: EC2, Auto-scaling, ALB, NLB', 'Serverless: AWS Lambda, API Gateway, DynamoDB', 'IAM Policies, CloudWatch, S3, CloudFront'],
                        'lab'           => 'Multi-Region Fault-Tolerant AWS Infrastructure'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Infrastructure as Code (IaC) with Terraform & Ansible',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Terraform Modules, State Management & Workspaces', 'Terragrunt for Multi-Environment DRY Architecture', 'Ansible Playbooks, Roles & Dynamic Inventory', 'Security Scans: tfsec, Checkov, Trivy'],
                        'lab'           => '100% Automated Zero-Touch Cloud Provisioning Pipeline'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Docker Containers & Enterprise Kubernetes (K8s)',
                        'duration'      => '5 Weeks (50 Hours)',
                        'topics'        => ['Multi-stage Docker Builds & Optimization', 'K8s Pods, Deployments, Services, Ingress Controllers', 'StatefulSets, PV/PVC, ConfigMaps, Secrets', 'Helm Charts, Operator Pattern, Custom Resource Definitions (CRDs)'],
                        'lab'           => 'Production EKS Cluster with Istio Service Mesh & Horizontal Pod Autoscaling'
                    ],
                    [
                        'module_number' => 5,
                        'title'         => 'CI/CD Pipelines, GitOps & Observability',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['GitHub Actions & GitLab CI Pipeline Design', 'GitOps with ArgoCD & Flux', 'Prometheus Metrics, PromQL & Grafana Dashboards', 'Centralized Logging: ELK & Loki Stack'],
                        'lab'           => 'Automated Canary & Blue-Green Deployment Engine with Observability'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.92,
                    'reviews_count'      => 312,
                    'enrolled_count'     => 840,
                    'level'              => 'Intermediate to Advanced',
                    'badge'              => 'High Demand 🚀',
                    'trending'           => true,
                    'projects_count'     => 7,
                    'emi_amount'         => 3900,
                    'instructor_name'    => 'Siddharth Menon',
                    'instructor_role'    => 'Lead Cloud Architect @ AWS Community Hero',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => 'AWS Certified Solutions Architect Professional. Led cloud migrations for 20+ multinational enterprises with 99.999% SLA targets.',
                    'skills'             => ['AWS', 'Kubernetes (K8s)', 'Docker', 'Terraform', 'Ansible', 'Linux', 'Helm', 'ArgoCD', 'Prometheus', 'Grafana'],
                    'tools'              => ['Terraform', 'Kubectl', 'Lens', 'GitLab CI', 'Datadog', 'HashiCorp Vault'],
                    'highlights'         => [
                        'Includes AWS Certified Solutions Architect & CKA exam preparation',
                        'Real production Kubernetes sandbox environments for each learner',
                        'Live simulation of high-traffic production incidents & root cause analysis',
                        'Dedicated interview prep with principal DevOps engineers'
                    ],
                    'prerequisites'      => 'Basic understanding of command line and web infrastructure fundamentals.',
                    'next_batch_date'    => 'September 8, 2026',
                    'seats_left'         => 8,
                ]
            ],
            [
                'name'            => 'Advanced Cyber Security, Ethical Hacking & SOC Operations',
                'code'            => 'CYBER-SEC-04',
                'category'        => 'Cyber Security',
                'duration_months' => 6,
                'total_hours'     => 220,
                'fee_amount'      => 52000,
                'mode'            => 'offline',
                'description'     => 'Learn offensive security, defensive SOC analysis, network penetration testing, web application security (OWASP Top 10), reverse engineering, SIEM monitoring, and digital forensics.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Network Penetration Testing & Reconnaissance',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['OSINT & Active/Passive Information Gathering', 'Wireshark, Nmap, Metasploit Framework', 'Vulnerability Scanning with Nessus & OpenVAS', 'Wireless & Perimeter Network Attacks'],
                        'lab'           => 'Enterprise Network Infiltration in Controlled Sandboxes'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Web Application Security & OWASP Top 10 Vulnerabilities',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['SQL Injection (Blind, Error, Union)', 'Cross-Site Scripting (XSS), CSRF, SSRF', 'Broken Authentication & Access Controls', 'API Security Penetration Testing with Burp Suite Pro'],
                        'lab'           => 'Live Bug Bounty Exploitation Simulation'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'SOC Analyst, SIEM & Threat Hunting',
                        'duration'      => '5 Weeks (50 Hours)',
                        'topics'        => ['Splunk Enterprise & Elastic SIEM Architecture', 'Log Analysis, Detection Engineering & Sigma Rules', 'MITRE ATT&CK Framework Mapping', 'Incident Response & Containment Playbooks'],
                        'lab'           => 'Live Cyber Range: Defending Against Ransomware in Real-time'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Malware Analysis, Digital Forensics & Compliance',
                        'duration'      => '5 Weeks (50 Hours)',
                        'topics'        => ['Static & Dynamic Malware Analysis in Cuckoo Sandbox', 'Memory Forensics with Volatility', 'ISO 27001, SOC2 & GDPR Compliance Frameworks', 'Mock Technical Interviews & Security Certifications Prep'],
                        'lab'           => 'End-to-End Forensic Investigation & Court Evidence Dossier'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.96,
                    'reviews_count'      => 295,
                    'enrolled_count'     => 620,
                    'level'              => 'Beginner to Advanced',
                    'badge'              => 'Govt & CEH Aligned 🛡️',
                    'trending'           => false,
                    'projects_count'     => 6,
                    'emi_amount'         => 4500,
                    'instructor_name'    => 'Col. Rakesh Nair (Retd.) & Team',
                    'instructor_role'    => 'Chief Information Security Officer & Cyber Defense Lead',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => '20+ years cybersecurity experience. Former defense cyber operations advisor, Certified Ethical Hacker (CEH Master), CISSP, OSCP certified.',
                    'skills'             => ['Burp Suite', 'Metasploit', 'Wireshark', 'Splunk', 'Nmap', 'Linux Kali', 'Python for Hackers', 'SIEM', 'OSINT', 'Forensics'],
                    'tools'              => ['Kali Linux', 'Burp Suite Pro', 'Splunk', 'Ghidra', 'Volatility', 'Nessus Pro'],
                    'highlights'         => [
                        'Live 24/7 dedicated Cyber Range Lab with isolated target environments',
                        'Certified Ethical Hacker (CEH) & CompTIA Security+ syllabus coverage',
                        'Real bug bounty hunting practice with bounty rewards',
                        '100% placement track record in top cybersecurity consulting firms'
                    ],
                    'prerequisites'      => 'Basic computer networking understanding and passion for defensive and offensive security.',
                    'next_batch_date'    => 'September 12, 2026',
                    'seats_left'         => 5,
                ]
            ],
            [
                'name'            => 'UI/UX Product Design & Design Systems with AI Tools',
                'code'            => 'UIUX-PRO-05',
                'category'        => 'Design & UI/UX',
                'duration_months' => 4,
                'total_hours'     => 160,
                'fee_amount'      => 36000,
                'mode'            => 'online',
                'description'     => 'Craft award-winning digital experiences. Learn User Research, Wireframing, Figma Masterclass, Design Systems (Tokens, Auto Layout, Variables), Interactive Micro-animations, Usability Testing, and Portfolio creation.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1581291518655-9523c932edcf?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'UX Research, Information Architecture & User Journeys',
                        'duration'      => '3 Weeks (30 Hours)',
                        'topics'        => ['Qualitative & Quantitative User Research', 'Empathy Maps, User Personas, Journey Mapping', 'Information Architecture & Card Sorting', 'Heuristic Evaluation & Competitor Audits'],
                        'lab'           => 'Comprehensive FinTech App UX Research Report'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Figma Mastery, Component Libraries & Design Systems',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Auto Layout 5.0, Component Variants, Properties', 'Design Tokens, Color Theory & Typographic Scales', 'Design Systems for Web, iOS & Android', 'Accessible UI Design (WCAG 2.2 AA Compliance)'],
                        'lab'           => 'Scalable 200+ Component Enterprise Design System'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'High-Fidelity Prototyping & Micro-animations',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Smart Animate & Interactive Component States', 'Protopie & Framer for Advanced Motion Design', 'AI Tools for Designers: Midjourney, Relume, Figma AI', 'Developer Handoff & Design Specifications'],
                        'lab'           => 'Interactive E-Commerce App with Delightful Micro-interactions'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Design Portfolio, Case Studies & Product Pitch',
                        'duration'      => '3 Weeks (30 Hours)',
                        'topics'        => ['Writing High-Impact UX Case Studies', 'Building Your Live Portfolio on Framer/Webflow', 'Design Interview Rounds: Whiteboard Challenges', 'App Critiques & Portfolio Review with Design Leads'],
                        'lab'           => 'Launch-Ready Dribbble & Behance Portfolio with 3 Case Studies'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.94,
                    'reviews_count'      => 210,
                    'enrolled_count'     => 580,
                    'level'              => 'Beginner to Intermediate',
                    'badge'              => 'Creative Star 🎨',
                    'trending'           => false,
                    'projects_count'     => 5,
                    'emi_amount'         => 3200,
                    'instructor_name'    => 'Meera Sen',
                    'instructor_role'    => 'Lead Product Designer @ Swiggy & ex-Adobe',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => '10+ years shaping top consumer and enterprise applications used by millions. Recipient of 3 international design awards.',
                    'skills'             => ['Figma', 'Framer', 'Design Systems', 'UX Research', 'Wireframing', 'Protopie', 'WCAG', 'Design Tokens', 'Midjourney'],
                    'tools'              => ['Figma', 'Framer', 'Protopie', 'Miro', 'Lottie', 'Notion'],
                    'highlights'         => [
                        'Build a stellar, job-ready portfolio with 3 comprehensive case studies',
                        'Master enterprise-grade Figma Design Systems and tokens',
                        'Weekly live critique sessions by design directors from top tech firms',
                        '1:1 portfolio polish and mock whiteboard design interview sessions'
                    ],
                    'prerequisites'      => 'No prior design experience needed. A creative mindset and eye for detail is all you need.',
                    'next_batch_date'    => 'September 15, 2026',
                    'seats_left'         => 7,
                ]
            ],
            [
                'name'            => 'Data Science, Big Data Engineering & Business Intelligence',
                'code'            => 'DATA-ENG-06',
                'category'        => 'AI & Data Science',
                'duration_months' => 6,
                'total_hours'     => 240,
                'fee_amount'      => 49000,
                'mode'            => 'hybrid',
                'description'     => 'Master end-to-end data pipelines. Learn Advanced SQL, Python, Apache Spark (PySpark), Apache Kafka, dbt, Snowflake, Databricks, and PowerBI / Tableau dashboards.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Advanced SQL & Data Modeling for Analytics',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Window Functions, CTEs & Recursive Queries', 'Star & Snowflake Dimensional Data Modeling', 'Database Performance Tuning & Indexing', 'PostgreSQL & BigQuery Fundamentals'],
                        'lab'           => 'Enterprise Multi-Million Row SQL Data Warehouse'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Big Data Processing with PySpark & Databricks',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Distributed Computing & Spark Architecture', 'PySpark DataFrames & RDD Optimizations', 'Delta Lake & Medallion Lakehouse Architecture (Bronze/Silver/Gold)', 'Databricks Workflows & Spark SQL'],
                        'lab'           => 'Real-Time Streaming Big Data Analytics Engine'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Data Pipelines with Apache Kafka, Airflow & dbt',
                        'duration'      => '6 Weeks (60 Hours)',
                        'topics'        => ['Event Streaming with Apache Kafka', 'Workflow Orchestration with Apache Airflow', 'Data Transformation with dbt (data build tool)', 'Data Quality Testing & Great Expectations'],
                        'lab'           => 'End-to-End Automated ELT Pipeline on Cloud'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Business Intelligence & Executive Dashboards with PowerBI',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['DAX Formulas & Power Query Data Modeling', 'Interactive Executive Dashboards & KPI Trackers', 'Storytelling with Data & Automated Refresh', 'Capstone Industry Project Defense'],
                        'lab'           => 'Live C-Suite Financial & Operations Dashboard'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.91,
                    'reviews_count'      => 185,
                    'enrolled_count'     => 710,
                    'level'              => 'Beginner to Advanced',
                    'badge'              => 'High ROI 📈',
                    'trending'           => false,
                    'projects_count'     => 6,
                    'emi_amount'         => 4300,
                    'instructor_name'    => 'Kavita Sundaram',
                    'instructor_role'    => 'Principal Data Architect @ Morgan Stanley Alum',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => '12+ years building enterprise Lakehouses and analytics backbones for tier-1 financial and e-commerce leaders.',
                    'skills'             => ['SQL', 'Python', 'PySpark', 'Snowflake', 'dbt', 'Airflow', 'Kafka', 'PowerBI', 'Databricks', 'Tableau'],
                    'tools'              => ['Databricks', 'Snowflake', 'DBeaver', 'PowerBI Desktop', 'Apache Airflow', 'Kafka Console'],
                    'highlights'         => [
                        'Work directly on real-world multi-terabyte data lakes and cloud warehouses',
                        'Learn the modern data stack: Snowflake, dbt, Databricks & Airflow',
                        '100% hands-on project based curriculum with cloud credits included',
                        'Guaranteed placement interviews with data-driven product companies'
                    ],
                    'prerequisites'      => 'Familiarity with spreadsheets or basic programming is helpful.',
                    'next_batch_date'    => 'September 18, 2026',
                    'seats_left'         => 9,
                ]
            ],
            [
                'name'            => 'Mobile App Engineering with Flutter & React Native Cross-Platform',
                'code'            => 'MOB-DEV-07',
                'category'        => 'Software Engineering',
                'duration_months' => 5,
                'total_hours'     => 190,
                'fee_amount'      => 42000,
                'mode'            => 'online',
                'description'     => 'Build stunning, native-speed iOS and Android mobile apps. Learn Dart & Flutter, React Native (Expo), Firebase backend, offline sync, push notifications, animations, and App Store publishing.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Dart Programming & Flutter Widget Architecture',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Dart OOP, Async Streams & Collections', 'Stateful vs Stateless Widgets, Custom Painters', 'Navigation 2.0 & Deep Linking', 'Responsive Multi-Device Layouts'],
                        'lab'           => 'Food Delivery App UI with Smooth Hero Animations'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'State Management (BLoC & Riverpod) & Backend Integration',
                        'duration'      => '5 Weeks (50 Hours)',
                        'topics'        => ['BLoC Pattern, Cubits & Riverpod Providers', 'REST & GraphQL Integration with Retrofit / Dio', 'Local Storage: Hive, Isar & SQLite', 'Firebase Auth, Firestore & Cloud Storage'],
                        'lab'           => 'Offline-First Social Network App with Live Feed'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'React Native with Expo & Native Device APIs',
                        'duration'      => '5 Weeks (50 Hours)',
                        'topics'        => ['Expo Router & File-based Navigation', 'Native Modules: Camera, GPS Geolocation, Biometrics', 'Push Notifications with FCM & Apple APNs', 'In-App Purchases (RevenueCat) & Stripe'],
                        'lab'           => 'Fitness Tracking Mobile App with Bluetooth Device Sync'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Performance Optimization & App Store / Play Store Launch',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Memory Leak Profiling & 60fps Animation Tuning', 'Automated CI/CD with Fastlane & GitHub Actions', 'Google Play Store & Apple App Store Guidelines', 'Capstone Production Mobile App Launch'],
                        'lab'           => 'Live Production App Released to Google Play Store'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.89,
                    'reviews_count'      => 160,
                    'enrolled_count'     => 490,
                    'level'              => 'Beginner to Intermediate',
                    'badge'              => 'Cross Platform 📱',
                    'trending'           => false,
                    'projects_count'     => 5,
                    'emi_amount'         => 3700,
                    'instructor_name'    => 'Arun Karthik',
                    'instructor_role'    => 'Staff Mobile Architect @ Ola & ex-Flipkart',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => 'Built mobile applications downloaded by over 50 million users across iOS and Android platforms.',
                    'skills'             => ['Flutter', 'Dart', 'React Native', 'Expo', 'Riverpod', 'Firebase', 'SQLite', 'Fastlane', 'iOS/Android'],
                    'tools'              => ['Android Studio', 'Xcode', 'VS Code', 'Postman', 'Figma', 'Firebase Console'],
                    'highlights'         => [
                        'Build and publish 2 live commercial apps on iOS & Android stores',
                        'Master both leading frameworks: Flutter (Dart) and React Native (Expo)',
                        '1:1 guidance on code modularity, state management and offline synchronization',
                        'Direct placement interview referrals with product-based mobile companies'
                    ],
                    'prerequisites'      => 'Basic understanding of programming logic in any language.',
                    'next_batch_date'    => 'September 20, 2026',
                    'seats_left'         => 10,
                ]
            ],
            [
                'name'            => 'Executive Product Management & Agile Tech Leadership',
                'code'            => 'PROD-MGMT-08',
                'category'        => 'Business & Leadership',
                'duration_months' => 4,
                'total_hours'     => 140,
                'fee_amount'      => 54000,
                'mode'            => 'hybrid',
                'description'     => 'Accelerate into high-growth Product Manager roles. Master Product Strategy, Discovery, PRD Writing, Roadmap Planning, Growth Metrics, A/B Testing, Pricing Strategy, and Stakeholder Alignment.',
                'thumbnail_path'  => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=1000&auto=format&fit=crop',
                'syllabus'        => [
                    [
                        'module_number' => 1,
                        'title'         => 'Product Thinking, Customer Discovery & Problem Definition',
                        'duration'      => '3 Weeks (30 Hours)',
                        'topics'        => ['First Principles Product Thinking', 'Jobs To Be Done (JTBD) Framework', 'Customer Interviewing & Opportunity Solution Trees', 'Market Sizing (TAM, SAM, SOM) & Unit Economics'],
                        'lab'           => 'Product Opportunity Assessment for an Emerging Market'
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'PRD Creation, User Stories & Agile Sprint Leadership',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['Writing World-Class Product Requirement Documents (PRDs)', 'User Stories, Acceptance Criteria & Backlog Grooming', 'Working with Engineering, Design & Data Science Teams', 'Scrum, Kanban & Release Management in Jira'],
                        'lab'           => 'Complete Production PRD for a Scalable SaaS Feature'
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Product Analytics, Growth Loops & A/B Experimentation',
                        'duration'      => '4 Weeks (40 Hours)',
                        'topics'        => ['North Star Metrics & Metric Trees', 'Funnel Analysis & Cohort Retention (Mixpanel/Amplitude)', 'Designing A/B Tests with Statistical Rigor', 'Viral Loops, Referral Programs & Monetization Strategies'],
                        'lab'           => 'Mixpanel Growth & Retention Optimization Engine'
                    ],
                    [
                        'module_number' => 4,
                        'title'         => 'Go-To-Market (GTM) Strategy & Executive PM Interviews',
                        'duration'      => '3 Weeks (30 Hours)',
                        'topics'        => ['GTM Launch Playbooks & Positioning', 'Pricing Psychology & Tier Structuring', 'PM Interview Frameworks: Product Design, Estimation, Root Cause Analysis', 'Mock PM Case Interviews with VP of Product Mentors'],
                        'lab'           => 'Comprehensive GTM & Product Pitch Presentation to VC Panel'
                    ]
                ],
                'meta'            => [
                    'rating'             => 4.97,
                    'reviews_count'      => 142,
                    'enrolled_count'     => 360,
                    'level'              => 'Executive & Mid-Career',
                    'badge'              => 'Executive Cohort 💼',
                    'trending'           => false,
                    'projects_count'     => 4,
                    'emi_amount'         => 4800,
                    'instructor_name'    => 'Tarun Bajaj',
                    'instructor_role'    => 'VP of Product @ Unicorn FinTech & ex-Amazon',
                    'instructor_avatar'  => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop',
                    'instructor_bio'     => '15+ years launching and scaling multi-billion dollar product portfolios. Mentored 500+ professionals into senior PM and Director roles.',
                    'skills'             => ['Product Strategy', 'PRD Writing', 'Jira', 'Mixpanel', 'A/B Testing', 'Growth Loops', 'Agile Scrum', 'Roadmapping', 'GTM Strategy'],
                    'tools'              => ['Jira', 'Mixpanel', 'Amplitude', 'Notion', 'Figma', 'Tableau'],
                    'highlights'         => [
                        'Live weekly masterclasses with seasoned Product Leaders and Founders',
                        'Build an executive product portfolio with 4 production PRDs and GTM plans',
                        'Intensive mock PM interviews covering product sense, metrics & strategy',
                        'Direct executive recruitment network with top funded startups'
                    ],
                    'prerequisites'      => 'Minimum 1-2 years of working experience in tech, consulting, operations, or marketing.',
                    'next_batch_date'    => 'September 25, 2026',
                    'seats_left'         => 3,
                ]
            ]
        ];

        foreach ($coursesData as $courseInfo) {
            $course = Course::updateOrCreate(
                ['code' => $courseInfo['code']],
                [
                    'branch_id'       => $branch->id,
                    'name'            => $courseInfo['name'],
                    'category'        => $courseInfo['category'],
                    'duration_months' => $courseInfo['duration_months'],
                    'total_hours'     => $courseInfo['total_hours'],
                    'fee_amount'      => $courseInfo['fee_amount'],
                    'mode'            => $courseInfo['mode'],
                    'description'     => $courseInfo['description'],
                    'thumbnail_path'  => $courseInfo['thumbnail_path'],
                    'syllabus'        => $courseInfo['syllabus'],
                    'meta'            => $courseInfo['meta'],
                    'is_active'       => true,
                ]
            );

            // Create upcoming demo batch for each course
            Batch::updateOrCreate(
                ['code' => 'BATCH-' . $courseInfo['code'] . '-2026'],
                [
                    'course_id'        => $course->id,
                    'branch_id'        => $branch->id,
                    'name'             => $courseInfo['name'] . ' (Cohort Fall 2026)',
                    'start_date'       => now()->addDays(rand(10, 30))->format('Y-m-d'),
                    'end_date'         => now()->addMonths($courseInfo['duration_months'])->format('Y-m-d'),
                    'class_time_start' => '18:30:00',
                    'class_time_end'   => '21:00:00',
                    'class_days'       => ['Mon', 'Wed', 'Fri'],
                    'max_students'     => 30,
                    'status'           => 'upcoming',
                    'room_number'      => 'Auditorium Lab ' . rand(1, 4),
                ]
            );
        }

        if ($this->command) {
            $this->command->info('✅ Seeded 8 flagship Creatix Institute courses and upcoming batches!');
        }
    }
}
