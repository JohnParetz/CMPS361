-- ============================================
-- PC Assist - Knowledge-Based Chatbot
-- CMPS361 - Module 13a
-- Database: chatbot_db
-- ============================================

-- Create knowledge base table

CREATE TABLE IF NOT EXISTS chatbot_knowledge (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    question VARCHAR(255) NOT NULL UNIQUE,
    answer TEXT NOT NULL,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ============================================
-- HARDWARE (10 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'what is a cpu',
    'A CPU executes instructions and performs general computing tasks.',
    'Hardware'
),
(
    'what is a gpu',
    'A GPU processes graphics and performs parallel computations.',
    'Hardware'
),
(
    'what is ram',
    'RAM temporarily stores data that your computer is actively using.',
    'Hardware'
),
(
    'what is an ssd',
    'An SSD is a fast storage device that uses flash memory.',
    'Hardware'
),
(
    'what is a motherboard',
    'A motherboard is the main circuit board that connects the CPU, RAM, storage, GPU, and other computer components.',
    'Hardware'
),
(
    'what is a power supply',
    'A power supply converts electricity from a wall outlet into power that computer components can use.',
    'Hardware'
),
(
    'what is vram',
    'VRAM is memory used by a graphics card to store textures, images, and other graphics data.',
    'Hardware'
),
(
    'what is the difference between ssd and hdd',
    'An SSD uses flash memory and is generally faster, quieter, and more resistant to physical shock than an HDD, which uses spinning magnetic disks.',
    'Hardware'
),
(
    'how much ram do i need',
    '8GB can handle basic tasks, 16GB is suitable for most everyday use and gaming, and 32GB or more is useful for demanding applications and multitasking.',
    'Hardware'
),
(
    'what is nvme',
    'NVMe is a storage protocol designed for high-speed SSDs that communicate through PCIe connections.',
    'Hardware'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- PERFORMANCE (8 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'why is my pc slow',
    'Check background applications, CPU usage, RAM usage, and available storage.',
    'Performance'
),
(
    'what is undervolting',
    'Undervolting reduces operating voltage to potentially lower power consumption and heat.',
    'Performance'
),
(
    'what is a bottleneck',
    'A bottleneck occurs when one computer component limits the performance of other components.',
    'Performance'
),
(
    'how can i make my pc faster',
    'Disable unnecessary startup programs, close unused applications, update drivers, free up storage, and consider upgrading RAM or switching to an SSD.',
    'Performance'
),
(
    'what is overclocking',
    'Overclocking increases the operating frequency of a component beyond its default settings. It can improve performance but may increase heat, power consumption, and instability.',
    'Performance'
),
(
    'why is my cpu usage so high',
    'High CPU usage can be caused by demanding applications, background processes, system updates, or malware. Use Task Manager to identify the responsible processes.',
    'Performance'
),
(
    'why is my ram usage so high',
    'High RAM usage may be caused by multiple open applications, browser tabs, background services, or applications with memory leaks.',
    'Performance'
),
(
    'does an ssd improve performance',
    'Yes. An SSD can improve boot times, application loading, file transfers, and overall system responsiveness. It does not usually significantly increase gaming FPS.',
    'Performance'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- TEMPERATURE (6 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'why is my pc overheating',
    'Common causes include dust buildup, poor airflow, failing fans, and old thermal paste.',
    'Temperature'
),
(
    'why is my pc loud',
    'High temperatures, dust buildup, and high fan speeds can increase noise.',
    'Temperature'
),
(
    'how do i check cpu temperature',
    'You can monitor CPU temperatures using software such as HWiNFO or HWMonitor.',
    'Temperature'
),
(
    'what is a normal cpu temperature',
    'Many desktop CPUs operate around 30 to 50 degrees Celsius at idle and 60 to 85 degrees under load. Safe temperatures depend on the specific processor and cooling system.',
    'Temperature'
),
(
    'what is thermal throttling',
    'Thermal throttling occurs when a component automatically reduces its performance to prevent overheating.',
    'Temperature'
),
(
    'how can i reduce gpu temperature',
    'Improve case airflow, clean dust from fans and filters, adjust the fan curve, limit frame rates, and consider a carefully tested undervolt.',
    'Temperature'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- MAINTENANCE (5 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'what is thermal paste',
    'Thermal paste improves heat transfer between a processor and its cooler.',
    'Maintenance'
),
(
    'how often should i clean my pc',
    'Inspect and clean your computer approximately every three to six months, depending on dust levels, pets, and your environment.',
    'Maintenance'
),
(
    'how do i clean my pc',
    'Turn off and unplug the computer. Use compressed air to remove dust while holding fans stationary. Avoid liquids and do not open the power supply.',
    'Maintenance'
),
(
    'how often should i replace thermal paste',
    'Thermal paste does not require a fixed replacement schedule. Consider replacing it if temperatures increase significantly or when removing the CPU cooler.',
    'Maintenance'
),
(
    'should i update my drivers',
    'Yes. Driver updates can improve compatibility, security, stability, and performance. Download drivers from official manufacturer websites.',
    'Maintenance'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- TROUBLESHOOTING (7 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'why is my pc not turning on',
    'Check the power cable, wall outlet, power supply switch, and external connections. If the problem continues, the power supply or another component may require inspection.',
    'Troubleshooting'
),
(
    'why does my pc randomly restart',
    'Random restarts may be caused by overheating, unstable power delivery, faulty RAM, driver issues, or unstable overclocking settings.',
    'Troubleshooting'
),
(
    'why is my screen black',
    'Check that the monitor is powered on, the correct input is selected, and the display cable is securely connected. Graphics drivers or hardware issues may also be responsible.',
    'Troubleshooting'
),
(
    'what is a blue screen',
    'A blue screen occurs when Windows encounters a critical error. Common causes include faulty drivers, hardware problems, and corrupted system files.',
    'Troubleshooting'
),
(
    'why does my pc keep freezing',
    'Freezing can result from insufficient memory, overheating, failing storage, driver problems, or unstable hardware settings.',
    'Troubleshooting'
),
(
    'why is my storage full',
    'Large applications, games, downloads, temporary files, and system updates can consume storage. Use Windows Storage settings to identify large files and applications.',
    'Troubleshooting'
),
(
    'why is my monitor flickering',
    'Monitor flickering may be caused by a damaged display cable, incorrect refresh rate, graphics driver issues, or a failing monitor.',
    'Troubleshooting'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- GAMING (5 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'what is fps',
    'FPS stands for frames per second and measures how many images a game renders each second. Higher FPS generally provides smoother gameplay.',
    'Gaming'
),
(
    'how can i increase my fps',
    'Lower graphics settings, reduce resolution, close unnecessary background applications, update GPU drivers, and check for hardware bottlenecks.',
    'Gaming'
),
(
    'what is vsync',
    'VSync synchronizes game frame presentation with the monitor refresh rate to reduce screen tearing, but it may increase input latency.',
    'Gaming'
),
(
    'what is refresh rate',
    'Refresh rate measures how many times a monitor updates its image per second. Common refresh rates include 60Hz, 144Hz, and 240Hz.',
    'Gaming'
),
(
    'why is my game stuttering',
    'Game stuttering may be caused by inconsistent frame times, insufficient RAM or VRAM, shader compilation, overheating, slow storage, or background processes.',
    'Gaming'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- NETWORKING (5 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'why is my internet slow',
    'Slow internet may be caused by weak Wi-Fi signals, network congestion, background downloads, router problems, or issues with your internet provider.',
    'Networking'
),
(
    'what is ping',
    'Ping measures the round-trip time for data to travel between your device and another network device or server. Lower ping generally means lower network latency.',
    'Networking'
),
(
    'is ethernet better than wifi',
    'Ethernet generally provides a more stable connection and lower latency than Wi-Fi, making it useful for gaming and large file transfers.',
    'Networking'
),
(
    'what is an ip address',
    'An IP address identifies a device or network interface and allows data to be routed across a network.',
    'Networking'
),
(
    'what is dns',
    'DNS stands for Domain Name System. It translates domain names into IP addresses that computers use to locate network services.',
    'Networking'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- SECURITY (4 Questions)
-- ============================================

INSERT INTO chatbot_knowledge (question, answer, category)
VALUES
(
    'what is malware',
    'Malware is malicious software designed to damage systems, steal information, spy on users, or gain unauthorized access.',
    'Security'
),
(
    'how do i protect my pc from viruses',
    'Keep your operating system updated, use reputable antivirus software, avoid suspicious downloads, and do not open unexpected email attachments.',
    'Security'
),
(
    'what is phishing',
    'Phishing is an attack that uses deceptive messages or websites to trick users into revealing passwords, financial information, or other sensitive data.',
    'Security'
),
(
    'what is a firewall',
    'A firewall monitors and controls incoming and outgoing network traffic according to security rules.',
    'Security'
)
ON CONFLICT (question) DO NOTHING;


-- ============================================
-- DATABASE VERIFICATION
-- ============================================

-- Display all questions and answers

SELECT * FROM chatbot_knowledge
ORDER BY id;

-- Display total number of questions

SELECT COUNT(*) AS total_questions
FROM chatbot_knowledge;

-- Display number of questions per category

SELECT category, COUNT(*) AS total_questions
FROM chatbot_knowledge
GROUP BY category
ORDER BY category;