<?php
require_once __DIR__ . '/app.php';

class Database {
    private static $instance = null;
    private $pdo;
    private $dbPath;

    private function __construct() {
        $this->dbPath = ROOT_PATH . '/data/magazine.db';

        // Create data directory if it doesn't exist
        $dataDir = ROOT_PATH . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        try {
            $this->pdo = new PDO('sqlite:' . $this->dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            $this->initialize();
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function initialize() {
        $this->createTables();
        $this->seedData();
    }

    private function createTables() {
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            email TEXT UNIQUE NOT NULL,
            display_name TEXT NOT NULL,
            avatar TEXT DEFAULT NULL,
            bio TEXT DEFAULT NULL,
            role TEXT DEFAULT 'author',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            description TEXT,
            color TEXT DEFAULT '#6366f1',
            icon TEXT DEFAULT 'fas fa-tag',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            excerpt TEXT,
            content TEXT NOT NULL,
            featured_image TEXT DEFAULT NULL,
            author_id INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            status TEXT DEFAULT 'published',
            is_featured INTEGER DEFAULT 0,
            views INTEGER DEFAULT 0,
            read_time INTEGER DEFAULT 5,
            tags TEXT DEFAULT '',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (author_id) REFERENCES users(id),
            FOREIGN KEY (category_id) REFERENCES categories(id)
        );

        CREATE TABLE IF NOT EXISTS comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            article_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            content TEXT NOT NULL,
            status TEXT DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT UNIQUE NOT NULL,
            subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        ";
        $this->pdo->exec($sql);
    }

    private function seedData() {
        // Check if already seeded
        $count = $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count > 0) return;

        // Seed users
        $users = [
            ['admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin@thepulse.com', 'Admin User', 'admin.jpg', 'Site administrator and editor-in-chief.', 'admin'],
            ['sarah_chen', password_hash('author123', PASSWORD_DEFAULT), 'sarah@thepulse.com', 'Sarah Chen', 'author1.jpg', 'Tech journalist and digital culture writer with 8 years of experience covering Silicon Valley.', 'author'],
            ['marcus_reed', password_hash('author123', PASSWORD_DEFAULT), 'marcus@thepulse.com', 'Marcus Reed', 'author2.jpg', 'Award-winning lifestyle writer and travel enthusiast based in New York.', 'author'],
            ['elena_vasquez', password_hash('author123', PASSWORD_DEFAULT), 'elena@thepulse.com', 'Elena Vasquez', 'author3.jpg', 'News correspondent covering global affairs, politics and economics.', 'author'],
            ['james_burton', password_hash('author123', PASSWORD_DEFAULT), 'james@thepulse.com', 'James Burton', 'author4.jpg', 'Technology reviewer and gadget enthusiast. Former software engineer turned writer.', 'author'],
        ];

        $stmt = $this->pdo->prepare('INSERT INTO users (username, password, email, display_name, avatar, bio, role) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($users as $user) {
            $stmt->execute($user);
        }

        // Seed categories
        $categories = [
            ['News', 'news', 'Breaking news and current events from around the world', '#ef4444', 'fas fa-newspaper'],
            ['Technology', 'technology', 'Latest in tech, gadgets, AI, and digital innovation', '#6366f1', 'fas fa-microchip'],
            ['Lifestyle', 'lifestyle', 'Style, wellness, travel, food and modern living', '#f59e0b', 'fas fa-heart'],
            ['Reviews', 'reviews', 'In-depth product reviews, book reviews and cultural critiques', '#10b981', 'fas fa-star'],
            ['Opinion', 'opinion', 'Perspectives, essays and commentary on current affairs', '#8b5cf6', 'fas fa-comment'],
            ['Science', 'science', 'Discoveries, research and the frontiers of human knowledge', '#06b6d4', 'fas fa-flask'],
        ];

        $stmt = $this->pdo->prepare('INSERT INTO categories (name, slug, description, color, icon) VALUES (?, ?, ?, ?, ?)');
        foreach ($categories as $cat) {
            $stmt->execute($cat);
        }

        // Seed articles
        $articles = [
            [
                'The AI Revolution Is Reshaping How We Work — And That\'s Just the Beginning',
                'ai-revolution-reshaping-work',
                'Artificial intelligence isn\'t just automating tasks — it\'s fundamentally transforming the nature of human creativity and professional identity.',
                '<p>The integration of artificial intelligence into the modern workplace has accelerated beyond even the most optimistic predictions of five years ago. What began as a set of narrow tools for specific tasks has evolved into something far more profound: a genuine partnership between human cognition and machine intelligence.</p>

<p>In offices from San Francisco to Singapore, workers are discovering that AI isn\'t the job-killer many feared, but rather a force multiplier that allows them to operate at a level of sophistication and scale previously unimaginable. Graphic designers are generating initial concepts in seconds rather than hours. Lawyers are reviewing thousands of documents overnight. Doctors are receiving diagnostic support that draws on millions of case studies.</p>

<h2>The Human Element</h2>

<p>But the story is more nuanced than productivity gains suggest. "The question isn\'t whether AI will change your job," says Dr. Priya Sharma, a researcher at MIT\'s Media Lab. "The question is whether you\'ll be the one directing that change or being directed by it."</p>

<p>This distinction matters enormously. Workers who approach AI as a collaborator — learning to prompt it effectively, understanding its limitations, and knowing when to override its suggestions — are finding themselves more valuable than ever. Meanwhile, those who resist engagement risk falling behind not to AI itself, but to colleagues who have mastered working alongside it.</p>

<h2>New Skills for a New Era</h2>

<p>Educational institutions are scrambling to adapt. Harvard Business School recently announced a curriculum overhaul that embeds AI literacy across all disciplines. "We\'re not training students to use ChatGPT," explains Dean Robert Higgins. "We\'re training them to think computationally — to understand when and how to leverage artificial intelligence as a strategic resource."</p>

<p>The economic implications are staggering. McKinsey estimates that AI could add $13 trillion to global GDP by 2030, but the distribution of these gains will depend heavily on how quickly workers and institutions adapt. Countries and companies that invest in AI education and integration today will likely hold significant advantages within the decade.</p>

<h2>Looking Forward</h2>

<p>What emerges from conversations with workers across industries is not fear, but a kind of thrilled uncertainty. The rules of professional life are being rewritten in real time, and nobody quite knows what the final chapter looks like. What we do know is that the most resilient strategy isn\'t resistance — it\'s curiosity.</p>

<p>The AI revolution isn\'t coming. It\'s here. And the most important thing any professional can do right now is show up to meet it.</p>',
                'tech-hero.jpg',
                2, 2, 'published', 1, 4821, 8,
                'AI, technology, future of work, automation',
            ],
            [
                'Inside the Quiet Luxury Movement: Why Less Is Truly More',
                'quiet-luxury-movement',
                'Forget flashy logos and trend-chasing. A new aesthetic of understated elegance is taking fashion by storm — and it speaks volumes about our shifting cultural values.',
                '<p>In a world saturated with maximalism, something interesting is happening in the upper echelons of fashion: a deliberate, almost defiant embrace of restraint. The "quiet luxury" movement — characterized by muted palettes, impeccable construction, and the conspicuous absence of conspicuous branding — has become the defining aesthetic of our cultural moment.</p>

<p>The roots of this shift are complex. In the aftermath of the pandemic, consumers who had spent years accumulating things began questioning what those things actually meant. Simultaneously, social media — long the engine of trend cycles — began to produce a kind of fatigue, a weariness with the relentless novelty of microtrends and fast fashion drops.</p>

<h2>The New Luxury Grammar</h2>

<p>At its core, quiet luxury is about legibility — but to a specific audience. "It\'s clothing that says nothing to most people and everything to the right ones," explains fashion critic Diana Walsh. "A $4,000 cashmere sweater with no logo is invisible to someone who doesn\'t know. To someone who does, it\'s extremely loud."</p>

<p>The look has become ubiquitous in certain circles: in the waiting rooms of private wealth managers, on the campuses of elite universities, in the green rooms of prestigious cultural institutions. Neutral tones — ivory, camel, slate gray, deep navy — form its palette. Natural fibers dominate. Every garment fits as though it was made for the person wearing it, because often it was.</p>

<h2>The Cultural Conversation</h2>

<p>Fashion, of course, never operates in a vacuum. The rise of quiet luxury reflects deeper anxieties about visibility, wealth, and social performance in an era of heightened scrutiny. When billionaires are targets of both cultural fascination and genuine anger, flying under the radar becomes its own kind of status signal.</p>

<p>But the movement has also democratized in interesting ways. High street brands have released their own interpretations — affordable basics in tonal palettes, "quiet" capsule wardrobes, anti-trend styling guides. Even those who cannot afford the genuine article can participate in the aesthetic\'s language.</p>

<p>Whether this represents a genuine shift in values or merely the latest trend wearing anti-trend clothing remains to be seen. But for now, in the most influential closets in the world, the loudest statement is silence.</p>',
                'lifestyle-hero.jpg',
                3, 3, 'published', 1, 3214, 6,
                'fashion, luxury, lifestyle, style, culture',
            ],
            [
                'Global Markets Rally as Inflation Data Signals Potential Rate Pause',
                'global-markets-rally-inflation-rate-pause',
                'Stocks surged worldwide after new data suggested central banks may be approaching the end of their historic tightening cycle, offering relief to investors after two turbulent years.',
                '<p>Financial markets around the world surged on Thursday as fresh inflation data from the United States came in cooler than expected, fueling hopes that the Federal Reserve and other major central banks may be nearing the end of their aggressive interest rate hiking campaigns.</p>

<p>The S&P 500 gained 2.3% in its best single-day performance in months, while the Dow Jones Industrial Average added more than 600 points. European and Asian markets logged similar gains, with Germany\'s DAX rising 1.8% and Japan\'s Nikkei adding 2.1%.</p>

<h2>The Numbers Behind the Rally</h2>

<p>The catalyst was the U.S. Consumer Price Index report, which showed annual inflation cooling to 3.2% — below the 3.6% that economists had forecast and significantly down from its peak of 9.1% in mid-2022. Core inflation, which strips out volatile food and energy prices, also decelerated more than expected.</p>

<p>"This is the data the Fed has been waiting for," said Carolyn Matthews, chief economist at Goldman Sachs. "It doesn\'t mean rate cuts are imminent, but it meaningfully increases the probability that we\'re at or near the peak of this tightening cycle."</p>

<h2>Bond Markets Respond</h2>

<p>The bond market reaction was equally dramatic. The yield on the 10-year Treasury note fell 15 basis points to 4.48% — a significant one-day move that reflects traders pricing in a lower probability of additional rate hikes. The two-year Treasury yield, which is most sensitive to Fed policy expectations, dropped even more sharply.</p>

<p>For consumers and businesses that have struggled with the highest borrowing costs in 16 years, the shift in market expectations offers a measure of relief. Mortgage rates, which closely track Treasury yields, could begin to ease if the trend continues — potentially reviving a housing market that has been nearly frozen by affordability constraints.</p>

<h2>Caution Remains</h2>

<p>Not all analysts are ready to declare victory. "One data point does not make a trend," cautioned David Park of Citigroup. "The Fed will want to see sustained evidence of disinflation before signaling any pivot. Markets may be getting ahead of themselves."</p>

<p>Indeed, Federal Reserve officials have repeatedly emphasized their commitment to returning inflation to the 2% target, even at the cost of slower economic growth. The next moves will depend heavily on data in coming months — and the markets will be watching every number with intensity.</p>',
                'news-hero.jpg',
                4, 1, 'published', 1, 5102, 5,
                'economy, markets, inflation, federal reserve, finance',
            ],
            [
                'Review: The New MacBook Pro M3 Max Is a Professional Beast',
                'review-macbook-pro-m3-max',
                'Apple\'s latest professional laptop pushes performance boundaries to new extremes — but at a price that demands serious reflection.',
                '<p>Apple has always played a long game with its professional hardware, and the MacBook Pro with M3 Max represents the culmination of a three-generation journey that has fundamentally rewritten the rules of laptop performance. This is a machine that does things desktop workstations struggled to do two years ago — in a chassis you can carry in a backpack.</p>

<h2>Performance: Genuinely Astonishing</h2>

<p>The M3 Max chip, built on TSMC\'s 3-nanometer process, is the star of the show. In our testing, it handled 8K RAW video editing in DaVinci Resolve without breaking a sweat — a workload that would require a multi-thousand dollar Mac Pro or high-end desktop PC to achieve similar results. Machine learning tasks that took minutes on competing hardware completed in seconds. Compiling large codebases felt instantaneous.</p>

<p>The unified memory architecture, now scalable to 128GB, eliminates the traditional bottleneck between CPU and GPU memory. This matters enormously for professional workflows: a 3D renderer can use the same memory pool as the compositor without any copying overhead. The real-world impact is substantial and measurable.</p>

<h2>Display: The Best Screen on a Laptop</h2>

<p>The 16-inch Liquid Retina XDR display remains the finest screen we\'ve tested on any laptop. The 1600 nits of peak HDR brightness makes HDR content genuinely impressive, while the P3 wide color gamut and True Tone technology ensure accuracy for color-critical work. The 120Hz ProMotion refresh rate keeps everything feeling fluid.</p>

<h2>Battery Life: Remarkable Given the Performance</h2>

<p>Perhaps the most impressive achievement is battery life. Despite its extraordinary performance, the M3 Max MacBook Pro managed 14 hours of our mixed productivity workload on a single charge. This defies the traditional performance-efficiency tradeoff that has defined laptop design for decades.</p>

<h2>The Hard Question: Who Is This For?</h2>

<p>At $3,999 for the base M3 Max configuration (and up to $7,000+ fully configured), this is not a computer for most people — and Apple isn\'t pretending otherwise. But for working professionals in video production, 3D, music production, or software development, the calculus is straightforward: this machine will save you time, and time is money.</p>

<p>For everyone else, the M3 Pro models at $2,000-$2,500 offer roughly 80% of the performance at 60% of the price, and are arguably the better value proposition for most professionals.</p>

<p><strong>Verdict: 9.5/10.</strong> The most powerful laptop ever made, in the most refined design Apple has ever produced. The price is real, but so is the return on investment for professionals who will use it to its potential.</p>',
                'review-hero.jpg',
                5, 4, 'published', 0, 2876, 7,
                'Apple, MacBook, review, technology, laptops',
            ],
            [
                'The Loneliness Epidemic: Why We\'re More Connected Than Ever But More Alone',
                'loneliness-epidemic-connected-alone',
                'Despite an unprecedented era of digital connectivity, rates of loneliness are rising across all age groups. What\'s driving this paradox, and what can we do about it?',
                '<p>We live in the most connected era in human history. Our smartphones give us instant access to billions of people. Social platforms promise community at scale. Video calls put faces in our homes from across the planet. And yet, according to mounting research, we have never been lonelier.</p>

<p>A major survey by Harvard\'s Making Caring Common project found that 36% of Americans reported feeling "serious loneliness" — including 61% of young adults aged 18 to 25, and 51% of mothers of young children. The numbers were similar across Europe and increasingly prevalent in East Asian societies that had traditionally measured very low on loneliness metrics.</p>

<h2>The Paradox Explained</h2>

<p>How is it possible to be simultaneously more connected and more alone? The answer, researchers suggest, lies in the quality rather than the quantity of our connections. "Social media optimizes for engagement, not for intimacy," explains Dr. Julianne Holt-Lunstad, one of the world\'s leading researchers on loneliness. "It gives us the performance of connection without the substance."</p>

<p>The distinction matters because what humans actually need for wellbeing isn\'t contact but belonging — a sense of being known, valued, and part of something larger than ourselves. Scrolling through a feed of acquaintances\' highlight reels can produce the paradoxical effect of making us feel more isolated, not less.</p>

<h2>The Health Stakes</h2>

<p>The stakes extend well beyond emotional discomfort. Research has established that chronic loneliness is associated with elevated cortisol levels, disrupted sleep, weakened immune function, and accelerated cognitive decline. Meta-analyses suggest that loneliness is as dangerous to health as smoking 15 cigarettes a day — and more dangerous than obesity.</p>

<p>"We\'ve spent decades fighting physical public health challenges," says U.S. Surgeon General Vivek Murthy, who issued an advisory on the loneliness epidemic. "We need to treat social connection as the health priority it is."</p>

<h2>What Works</h2>

<p>The research on interventions is promising but requires patience. What works isn\'t apps or digital communities, but rather the deliberate cultivation of real-world bonds: joining clubs, volunteering, participating in religious or spiritual communities, maintaining consistent one-on-one friendships. The key variable appears to be regularity and reciprocity — showing up consistently for others and being shown up for in return.</p>

<p>Small structural changes can also make a significant difference. Urban designers are increasingly incorporating "third places" — spaces beyond home and work where casual community forms — into city planning. Employers are reconsidering remote work policies with social health in mind.</p>

<p>None of this is simple. But the recognition that loneliness is a public health crisis rather than a personal failure may itself be part of the solution.</p>',
                'lifestyle2.jpg',
                3, 3, 'published', 0, 4123, 8,
                'mental health, loneliness, social media, wellness, community',
            ],
            [
                'James Webb Telescope Discovers Evidence of Water Vapor in Rocky Exoplanet Atmosphere',
                'webb-telescope-water-vapor-exoplanet',
                'In a discovery that rewrites the boundaries of habitability research, NASA\'s James Webb Space Telescope has detected water vapor signatures in the atmosphere of a super-Earth 120 light-years away.',
                '<p>NASA\'s James Webb Space Telescope has delivered what may be its most significant scientific finding yet: potential evidence of water vapor in the atmosphere of a rocky, potentially habitable exoplanet, scientists announced this week. The discovery, if confirmed, would represent a watershed moment in the search for life beyond Earth.</p>

<p>The planet in question, designated K2-18b, orbits within the habitable zone of a red dwarf star approximately 120 light-years from Earth. At 8.6 times the mass of Earth, it falls into a class of worlds known as "sub-Neptunes" or "Hycean" planets — theoretical worlds with hydrogen-rich atmospheres and vast liquid water oceans beneath them.</p>

<h2>What Webb Detected</h2>

<p>Using its powerful Near-Infrared Spectrograph, Webb analyzed the light filtering through K2-18b\'s atmosphere as the planet transited its host star. The spectral signatures revealed the presence of methane, carbon dioxide, and most intriguingly, dimethyl sulfide — a molecule that on Earth is produced almost exclusively by phytoplankton and other living organisms.</p>

<p>"This is the first time we\'ve detected a potential biosignature molecule in the atmosphere of a planet in the habitable zone," said Dr. Nikku Madhusudhan of Cambridge University, who led the research team. "We want to be very careful not to overclaim — there could be abiotic sources we haven\'t considered. But this is extraordinarily exciting."</p>

<h2>Caution and Context</h2>

<p>The scientific community has responded with a mixture of excitement and appropriate skepticism. The detection is statistically significant — the team reports a confidence level above 3-sigma — but independent confirmation will be essential before any strong conclusions can be drawn.</p>

<p>"Finding dimethyl sulfide is remarkable, but we need more observations," said Sarah Rugheimer of Oxford University, who was not involved in the study. "Webb has the capability to observe this planet many more times, and that\'s what the field needs right now."</p>

<h2>What Comes Next</h2>

<p>The team plans additional observations in coming months, focusing on building statistical confidence and searching for additional biosignature molecules. Even if the dimethyl sulfide signal proves to be of non-biological origin, the detection of carbon dioxide and methane in a habitable-zone exoplanet represents genuine progress in atmospheric characterization.</p>

<p>What\'s clear is that Webb has opened a new era in exoplanet science — one where the question of life elsewhere in the universe is moving from philosophical speculation toward empirical investigation.</p>',
                'science.jpg',
                2, 6, 'published', 1, 6734, 6,
                'space, NASA, James Webb, exoplanet, astrobiology, science',
            ],
            [
                'The Return of the Third Place: Why Coffee Shops Are Becoming Community Centers',
                'return-third-place-coffee-shops',
                'As remote work persists and urban isolation grows, a new generation of neighborhood coffee shops is reinventing what it means to be a gathering place.',
                '<p>There\'s a coffee shop in Portland\'s Pearl District that doesn\'t take reservations, has deliberately limited its Wi-Fi to prevent extended laptop sessions, and closes at 3pm. It\'s almost always full. On weekend mornings, there\'s regularly a line out the door.</p>

<p>This is not an accident. Sunbird Coffee, opened by former urban planner Maya Rodriguez in 2021, was designed from the ground up as what sociologists call a "third place" — somewhere between the private sphere of home and the transactional environment of work where community forms organically.</p>

<h2>The Third Place Concept</h2>

<p>The term was coined by sociologist Ray Oldenburg in his 1989 book "The Great Good Place," in which he argued that democracies and communities depend on neutral gathering spaces where people of diverse backgrounds can mix as equals. Pubs in England, piazzas in Italy, front porches in the American South — these were the forums where civic life was conducted, where neighbors became friends, where social fabric was woven.</p>

<p>Oldenburg argued that the American suburb, designed around car travel and private property, had systematically destroyed the third place. And for decades, he appeared to be right.</p>

<h2>The Pandemic Paradox</h2>

<p>The COVID-19 pandemic, which shuttered third places worldwide, paradoxically demonstrated their value. When cafés and bars closed, communities fractured. When they reopened, people returned with a hunger that surprised even their owners. "We thought people would want to stay home," says Rodriguez. "They were desperate to leave."</p>

<p>This renewed appreciation, combined with the loneliness endemic to remote-work culture, has fueled a wave of intentional community-building in the hospitality industry. Increasingly, the most successful coffee shops, bars, and neighborhood restaurants are thinking not just about the quality of their products, but about the quality of the interactions they facilitate.</p>',
                'lifestyle3.jpg',
                3, 3, 'published', 0, 1987, 5,
                'community, coffee, urban planning, lifestyle, third places',
            ],
            [
                'The Rise of Agentic AI: When Your Software Starts Making Decisions',
                'rise-agentic-ai-software-decisions',
                'The next frontier in artificial intelligence isn\'t chatbots — it\'s autonomous agents that can plan, execute multi-step tasks, and interact with the world on your behalf.',
                '<p>For the past two years, the AI conversation has centered on large language models: the systems that generate text, answer questions, and hold conversations. But the frontier has moved. The most significant developments in AI research now involve a different paradigm entirely: agentic AI — systems that don\'t just respond to queries but autonomously pursue goals.</p>

<p>The difference is profound. A conventional chatbot, presented with the task "research competitors and prepare a summary report," will answer questions about how to do that. An agentic AI will open a browser, conduct searches, read documents, compare information, draft a report, and deliver it — without any additional human input.</p>

<h2>What Agents Can Do</h2>

<p>The capabilities of current AI agents are simultaneously impressive and limited. On structured, well-defined tasks, they perform remarkably well. OpenAI\'s Operator can book restaurants, fill out forms, and navigate websites. Anthropic\'s Claude can write and execute code, read files, and use software tools. Google\'s Project Mariner can perform complex multi-step research tasks.</p>

<p>But the limitations are also real. AI agents remain brittle in unexpected situations, can make costly errors that are hard to reverse, and require careful human oversight in high-stakes contexts. "We\'re in the equivalent of the early automobile era," says AI safety researcher Yoshua Bengio. "The technology is real and it works, but we haven\'t yet figured out all the ways it can go wrong."</p>

<h2>Enterprise Adoption</h2>

<p>Despite these caveats, enterprise adoption is accelerating rapidly. According to a recent Gartner survey, 40% of enterprise technology executives report actively piloting agentic AI systems, with a particular focus on customer service, software development, data analysis, and document processing.</p>

<p>The economic case is compelling. An AI agent that can process insurance claims, for instance, can handle volumes that would require hundreds of human workers — at a fraction of the cost and in a fraction of the time. For knowledge work tasks that are both high-volume and well-structured, the productivity implications are enormous.</p>

<h2>The Human Question</h2>

<p>What does the rise of agency mean for human workers? The answer depends heavily on how organizations choose to deploy these systems. Companies that treat agents as replacements for workers will extract short-term productivity gains. Companies that treat them as augmentation tools — amplifying what human workers can do — may find themselves with significant advantages in terms of both output quality and talent retention.</p>

<p>What\'s certain is that the question is no longer hypothetical. Agentic AI is here, and every organization will need a considered answer to what role it plays.</p>',
                'tech2.jpg',
                2, 2, 'published', 0, 3456, 7,
                'AI, agents, automation, technology, future',
            ],
            [
                'Opinion: We Need to Talk About the Death of the Office',
                'opinion-death-of-office-remote-work',
                'Four years into the remote work experiment, we\'re still pretending the question of where we work is a matter of personal preference. It\'s not. It\'s a question about what we value as a society.',
                '<p>The office is dying, and we\'ve been too polite to say so. Four years after the pandemic reshuffled the geography of work, the data is unambiguous: given the choice, the majority of knowledge workers prefer not to commute to a dedicated office space, and companies that mandate return-to-office face measurably higher turnover and lower satisfaction scores.</p>

<p>And yet — and this is the part that gets complicated — something real has been lost in the transition. Not the office itself, which was often an inefficient, politically fraught, and frankly inhospitable environment. But the things the office enabled: the serendipitous hallway conversation that launched a project, the ambient sense of shared purpose that comes from literally occupying the same space, the mentorship that happens not in scheduled calls but in the unstructured margins of a shared workday.</p>

<h2>What the Data Actually Shows</h2>

<p>Productivity research on remote work is genuinely mixed, and much of it depends on how you measure productivity. For individual output on clearly defined tasks, remote workers often outperform their office-bound counterparts. For collaborative innovation — the messy, hard-to-quantify process of generating and refining new ideas together — the evidence favors in-person interaction, at least some of the time.</p>

<p>A Stanford study found that remote workers reported higher satisfaction and lower attrition, but also experienced slower career progression and fewer breakthrough innovations. The implication is that remote work is excellent for execution and problematic for exploration — a distinction that matters enormously for organizations whose value derives from new ideas.</p>

<h2>The Real Stakes</h2>

<p>What frustrates me about this debate is how rarely it engages with the genuine civic and social implications. Offices aren\'t just economic units — they\'re community anchors. The collapse of downtown foot traffic in major cities has had real consequences for small businesses, restaurants, transit systems, and the tax bases that fund schools and services.</p>

<p>This is not an argument for forcing people back to offices. It\'s an argument for taking seriously the second-order effects of a transformation that has happened too fast for us to fully understand. The question isn\'t "office or remote?" It\'s "what kind of society do we want, and how should we work in service of that?"</p>

<p>That\'s a conversation worth having. We just need to actually have it.</p>',
                'opinion.jpg',
                4, 5, 'published', 0, 2345, 6,
                'remote work, office, opinion, work culture, society',
            ],
            [
                'Review: Bottega Veneta\'s Latest Collection Redefines Italian Luxury',
                'review-bottega-veneta-collection',
                'Matthieu Blazy\'s third collection for the storied Italian house is a master class in the art of making simplicity feel extraordinary.',
                '<p>There is a particular kind of confidence required to make clothes that look, to the untrained eye, like they might have been purchased at a sensibly priced high street shop — and charge several thousand dollars for them. Matthieu Blazy has this confidence in abundance, and his third collection for Bottega Veneta, shown last week in Milan, demonstrates exactly why he\'s considered the most interesting designer working in luxury fashion today.</p>

<p>The collection opened with what appeared to be a simple white T-shirt and jeans. It was, of course, neither simple nor inexpensive. The T-shirt was rendered in leather so supple it draped like jersey fabric. The jeans — also leather — were cut with a precision that made them appear effortless while being anything but. The message was immediate and deliberate: at Bottega Veneta, the luxury is in the execution, not the logo.</p>

<h2>The Craft Argument</h2>

<p>This is the central argument of Blazy\'s tenure, and it\'s a compelling one. In an era of designer streetwear and branded basics, Bottega has positioned itself as the counterpoint — the house that justifies its prices through extraordinary craftsmanship rather than brand cachet. The famous Intrecciato weave, the house\'s signature technique, appeared throughout in new applications: woven into what appeared to be knit sweaters, incorporated into bags with structures we hadn\'t seen before.</p>

<p>The leatherwork across the collection was genuinely astonishing. A beaded evening dress — each bead a tiny folded piece of leather — represented hundreds of hours of artisanal labor. A trench coat rendered in nappa leather moved with the ease of fabric. These are the kinds of pieces that justify not just the price tag, but the entire concept of luxury itself.</p>

<h2>The Styling: Beautifully Human</h2>

<p>What distinguishes Blazy\'s work from his contemporaries is a fundamental humaneness. His clothes are designed for people who live in them, not for photographs. The silhouettes are generous without being shapeless, the proportions are flattering rather than challenging, the palette — spanning cognac, ivory, warm brown, deep burgundy — is wearable in the fullest sense of the word.</p>

<p>This season, he leaned further into sportswear references: running shoes in the Intrecciato weave, bomber jackets rendered in buttery suede, hoodies cut from cashmere so dense it barely resembled the garment\'s casual origins. The effect was of extraordinary luxury wearing the mask of everyday ease.</p>

<p><strong>Verdict:</strong> A collection that argues powerfully for the continued relevance of craft luxury in a world obsessed with brand spectacle. Blazy is building something special.</p>',
                'review2.jpg',
                3, 4, 'published', 0, 1876, 5,
                'fashion, luxury, review, Bottega Veneta, Italian fashion',
            ],
        ];

        $stmt = $this->pdo->prepare('INSERT INTO articles (title, slug, excerpt, content, featured_image, author_id, category_id, status, is_featured, views, read_time, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($articles as $article) {
            $stmt->execute($article);
        }

        // Seed sample comments
        $comments = [
            [1, 'Alex Thompson', 'alex@example.com', 'Fascinating read. The point about AI as a collaborator rather than a replacement resonates with my experience in software development.', 'approved'],
            [1, 'Priya Nair', 'priya@example.com', 'I think the transition is happening faster than most people realize. Great coverage of the topic.', 'approved'],
            [2, 'James Liu', 'james@example.com', 'The observation about quiet luxury being "loud to those who know" is brilliant. Says everything about how status works today.', 'approved'],
            [3, 'Maria Santos', 'maria@example.com', 'Finally some positive economic news. Let\'s hope the trend continues.', 'approved'],
            [6, 'Dr. Robert Kim', 'rkim@example.com', 'The dimethyl sulfide finding is genuinely remarkable. I\'m cautiously optimistic but agree that more observations are needed.', 'approved'],
        ];

        $stmt = $this->pdo->prepare('INSERT INTO comments (article_id, name, email, content, status) VALUES (?, ?, ?, ?, ?)');
        foreach ($comments as $comment) {
            $stmt->execute($comment);
        }
    }
}

// Helper function to get DB connection
function db() {
    return Database::getInstance()->getConnection();
}
