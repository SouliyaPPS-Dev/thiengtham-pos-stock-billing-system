<?php
$asset = fn(string $p) => url('/public/assets/landing/' . $p);

$services = [
    ['icon' => 'fa-bolt', 'title' => 'Electrical Equipment Supply', 'desc' => 'Quality electrical products and equipment for residential, commercial, and industrial needs.'],
    ['icon' => 'fa-building', 'title' => 'Electrical Installation', 'desc' => 'Professional electrical installation for buildings, hotels, and project sites.'],
    ['icon' => 'fa-tools', 'title' => 'General Electrical Work', 'desc' => 'Reliable maintenance, repair, and general electrical service by experienced technicians.'],
    ['icon' => 'fa-network-wired', 'title' => 'Computer Network Installation', 'desc' => 'Structured network setup for offices, businesses, and facilities.'],
    ['icon' => 'fa-video', 'title' => 'CCTV Installation', 'desc' => 'Security camera systems installed for safety, monitoring, and peace of mind.'],
];

$history = [
    ['year' => '1997', 'title' => 'Founded as an Electric Shop', 'desc' => 'Khomsanh Paphassarang started Thiengtham Electric as an electric shop.'],
    ['year' => '2002', 'title' => 'Electrical Installation Services', 'desc' => 'The company began offering electrical installation services.'],
    ['year' => '2006', 'title' => 'B2B Electrical Equipment', 'desc' => 'The company started selling business-to-business (B2B) electrical equipment.'],
    ['year' => '2012', 'title' => 'IT Services', 'desc' => 'The company started providing IT services.'],
];

$projects = [
    ['year' => '2006', 'name' => 'Vansana Riverside Hotel', 'type' => 'Hospitality', 'img' => $asset('project-vansana.jpg'), 'desc' => 'Completed hospitality project — full electrical works for the riverside hotel.'],
    ['year' => '2008', 'name' => 'Teehao Hotel', 'type' => 'Hospitality', 'img' => $asset('project-teehao.jpg'), 'desc' => 'One of our earlier completed hotel projects.'],
    ['year' => '2013', 'name' => 'Salana Hotel', 'type' => 'Hospitality', 'img' => $asset('project-salana.jpg'), 'desc' => 'Completed hospitality project delivered to professional standards.'],
    ['year' => '2014', 'name' => 'Vientiane Waste Transfer Station', 'type' => 'Infrastructure', 'img' => $asset('project-waste.jpg'), 'desc' => 'Completed infrastructure project in Vientiane.'],
    ['year' => '2016', 'name' => 'Urbannite Hotel', 'type' => 'Hospitality', 'img' => null, 'desc' => 'Completed hospitality project.'],
    ['year' => '2024', 'name' => 'Nava Hotel, Luang Prabang', 'type' => 'Hospitality', 'img' => $asset('project-nava.jpg'), 'desc' => 'Our latest completed hospitality project in Luang Prabang.'],
];

$customers = [
    ['name' => 'CK Power Public Company Limited (Lao)', 'img' => $asset('customers/ckpower.jpg')],
    ['name' => 'Boart Longyear', 'img' => $asset('customers/boart.jpg')],
    ['name' => 'RMA', 'img' => $asset('customers/rma.jpg')],
    ['name' => 'Nam Ngum 2 Power Company', 'img' => $asset('customers/namngum2.jpg')],
    ['name' => 'Starbucks Lao', 'img' => $asset('customers/starbucks.jpg')],
    ['name' => 'Xayaburi Power Company Limited', 'img' => $asset('customers/xayaburi.jpg')],
    ['name' => 'Luang Prabang Power Company Limited', 'img' => $asset('customers/luangprabang.jpg')],
];
?>
<style>
    .landing-grid {
        background-image: radial-gradient(rgba(14, 165, 233, .16) 1px, transparent 1px);
        background-size: 28px 28px;
    }
    .dark .landing-grid {
        background-image: radial-gradient(rgba(56, 189, 248, .14) 1px, transparent 1px);
    }
    .landing-card {
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .landing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 48px -24px rgba(14, 165, 233, .45);
        border-color: hsl(var(--primary) / .45);
    }
    .landing-img-zoom img { transition: transform .6s ease; }
    .landing-card:hover .landing-img-zoom img { transform: scale(1.06); }
    .landing-reveal { animation: landingFade .7s ease both; }
    @keyframes landingFade { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
</style>

<!-- ================= HERO ================= -->
<section class="relative overflow-hidden bg-slate-950 text-white">
    <img src="<?= $asset('cover.jpg') ?>" alt="" aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover opacity-45" fetchpriority="high">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-slate-950/45"></div>
    <div class="absolute inset-0 landing-grid opacity-50"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-sky-500/25 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -left-24 w-96 h-96 bg-amber-400/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="landing-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15 text-sm font-bold mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Since 1997 · Vientiane, Laos
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-[1.08] tracking-tight">
                    Thiengtham <span class="text-sky-400">Electric</span>
                </h1>
                <p class="mt-5 text-lg sm:text-xl text-slate-300 max-w-2xl leading-relaxed">
                    Electrical equipment supply and installation — trusted by businesses, hotels,
                    and infrastructure projects across Laos for nearly three decades.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="<?= url('/shop') ?>"
                       class="inline-flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-400 text-slate-950 font-black px-7 py-4 rounded-2xl transition-all shadow-lg shadow-sky-500/30">
                        <i class="fas fa-store"></i> Visit Shop
                    </a>
                    <a href="#contact"
                       class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold px-7 py-4 rounded-2xl backdrop-blur-sm transition-all">
                        <i class="fas fa-phone"></i> Contact Us
                    </a>
                </div>
                <div class="mt-10 grid grid-cols-3 gap-3 sm:gap-4 max-w-xl">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <div class="text-2xl font-black text-sky-400">1997</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Founded</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <div class="text-2xl font-black text-sky-400">5+</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Core Services</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <div class="text-2xl font-black text-sky-400">7+</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Key Customers</div>
                    </div>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <div class="absolute inset-0 bg-gradient-to-tr from-sky-500/25 to-transparent rounded-[2rem] blur-2xl"></div>
                <div class="relative bg-white/5 backdrop-blur-md border border-white/15 rounded-[2rem] p-7 shadow-2xl">
                    <img src="<?= $asset('logo_main.jpeg') ?>" alt="Thiengtham Electric"
                         class="w-40 object-contain mb-5 drop-shadow-lg" width="900" height="538">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center"><i class="fas fa-info"></i></span>
                        <h2 class="text-xl font-black">Company Overview</h2>
                    </div>
                    <p class="text-slate-300 leading-relaxed text-sm">
                        Thiengtham Electric supplies electrical equipment and provides electrical
                        installation services. Founded in 1997 by Khomsanh Paphassarang, based in
                        Ban Tanmexay, Xaythani District, Vientiane.
                    </p>
                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center gap-3 text-slate-200">
                            <span class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center flex-shrink-0"><i class="fas fa-map-marker-alt"></i></span>
                            Ban Tanmexay, Xaythani District, Vientiane
                        </div>
                        <div class="flex items-center gap-3 text-slate-200">
                            <span class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center flex-shrink-0"><i class="fas fa-phone"></i></span>
                            <a href="tel:+8562022234098" class="hover:text-white transition-colors">+856 20 2223 4098</a>
                        </div>
                        <div class="flex items-center gap-3 text-slate-200">
                            <span class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope"></i></span>
                            <a href="mailto:thiengtham2016@gmail.com" class="hover:text-white transition-colors break-all">thiengtham2016@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="py-16 lg:py-24 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start">
            <div>
                <span class="text-sm font-black tracking-widest uppercase text-primary">About The Company</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-black text-foreground tracking-tight">
                    Powering projects with experience and trust
                </h2>
                <p class="mt-5 text-muted-foreground leading-relaxed">
                    From a local electric shop in 1997 to a trusted provider of electrical equipment,
                    installation, and IT services, Thiengtham Electric has grown alongside Laos's
                    development. We serve businesses, hospitality projects, infrastructure, and
                    industrial customers with practical expertise and dependable service.
                </p>
                <div class="mt-8 grid sm:grid-cols-2 gap-4">
                    <div class="landing-card bg-card border border-border rounded-2xl p-5">
                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-3"><i class="fas fa-bullseye"></i></div>
                        <div class="text-foreground font-black text-lg mb-1">Mission</div>
                        <p class="text-sm text-muted-foreground">Deliver safe, reliable electrical solutions and quality equipment for every project.</p>
                    </div>
                    <div class="landing-card bg-card border border-border rounded-2xl p-5">
                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-3"><i class="fas fa-award"></i></div>
                        <div class="text-foreground font-black text-lg mb-1">Experience</div>
                        <p class="text-sm text-muted-foreground">Nearly 30 years of hands-on work in electrical supply, installation, and technical services.</p>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <span class="px-4 py-2 rounded-full bg-muted border border-border text-sm font-bold text-muted-foreground"><i class="fas fa-check text-primary mr-1.5"></i>Founded 1997</span>
                    <span class="px-4 py-2 rounded-full bg-muted border border-border text-sm font-bold text-muted-foreground"><i class="fas fa-check text-primary mr-1.5"></i>Founder: Khomsanh Paphassarang</span>
                    <span class="px-4 py-2 rounded-full bg-muted border border-border text-sm font-bold text-muted-foreground"><i class="fas fa-check text-primary mr-1.5"></i>Based in Vientiane</span>
                </div>
            </div>

            <div class="bg-card border border-border rounded-3xl p-6 md:p-8 shadow-sm">
                <h3 class="text-xl font-black text-foreground mb-6 flex items-center gap-2">
                    <span class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center"><i class="fas fa-history text-sm"></i></span>
                    Our History
                </h3>
                <div class="relative pl-1">
                    <div class="absolute left-[2.35rem] top-3 bottom-3 w-px bg-border"></div>
                    <?php foreach ($history as $i => $item): ?>
                    <div class="relative flex gap-4 <?= $i < count($history) - 1 ? 'mb-6' : '' ?>">
                        <div class="relative z-10 flex-shrink-0 w-16 h-16 rounded-2xl bg-primary/10 text-primary border border-primary/20 font-black flex items-center justify-center text-sm">
                            <?= htmlspecialchars($item['year']) ?>
                        </div>
                        <div class="pt-2">
                            <div class="font-bold text-foreground"><?= htmlspecialchars($item['title']) ?></div>
                            <div class="text-sm text-muted-foreground mt-1 leading-relaxed"><?= htmlspecialchars($item['desc']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section id="services" class="py-16 lg:py-24 bg-muted/40 border-y border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-sm font-black tracking-widest uppercase text-primary">Our Services</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-black text-foreground tracking-tight">Complete electrical and technical services</h2>
            <p class="mt-4 text-muted-foreground">From supply to installation, we provide practical solutions for homes, businesses, and large projects.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $svc): ?>
            <div class="landing-card bg-card border border-border rounded-3xl p-6 flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-xl mb-5"><i class="fas <?= $svc['icon'] ?>"></i></div>
                <h3 class="text-lg font-black text-foreground"><?= htmlspecialchars($svc['title']) ?></h3>
                <p class="mt-2 text-sm text-muted-foreground leading-relaxed flex-1"><?= htmlspecialchars($svc['desc']) ?></p>
            </div>
            <?php endforeach; ?>

            <div class="landing-card rounded-3xl p-6 flex flex-col justify-between text-white relative overflow-hidden bg-gradient-to-br from-sky-600 to-cyan-700 border border-sky-500/30">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center text-xl mb-5"><i class="fas fa-store"></i></div>
                    <h3 class="text-lg font-black">Online Shop</h3>
                    <p class="mt-2 text-sm text-white/85 leading-relaxed">Browse available electrical products and order online with delivery across Vientiane.</p>
                </div>
                <a href="<?= url('/shop') ?>" class="mt-5 inline-flex items-center gap-2 font-black text-sm hover:gap-3 transition-all">
                    Shop now <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ================= PROJECTS ================= -->
<section id="projects" class="py-16 lg:py-24 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <span class="text-sm font-black tracking-widest uppercase text-primary">Selected Projects</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-black text-foreground tracking-tight">Projects we are proud of</h2>
                <p class="mt-3 text-muted-foreground max-w-2xl">A selection of completed hospitality and infrastructure projects delivered by our team.</p>
            </div>
            <a href="<?= url('/shop') ?>" class="inline-flex items-center gap-2 text-primary font-bold hover:gap-3 transition-all">
                Browse products <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($projects as $project): ?>
            <div class="landing-card bg-card border border-border rounded-3xl overflow-hidden flex flex-col">
                <div class="relative aspect-[16/10] overflow-hidden bg-muted landing-img-zoom">
                    <?php if (!empty($project['img'])): ?>
                        <img src="<?= $project['img'] ?>" alt="<?= htmlspecialchars($project['name']) ?>"
                             class="w-full h-full object-cover" loading="lazy" width="1400" height="785">
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-br from-primary/10 to-primary/5 text-primary">
                            <i class="fas fa-hotel text-3xl opacity-70"></i>
                            <span class="text-xs font-bold opacity-70">Completed Project</span>
                        </div>
                    <?php endif; ?>
                    <span class="absolute top-3 left-3 text-xs font-black px-3 py-1.5 rounded-full bg-slate-950/80 text-white backdrop-blur-sm"><?= htmlspecialchars($project['year']) ?></span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-[11px] font-black px-2.5 py-1 rounded-full bg-primary/10 text-primary uppercase tracking-wide"><?= htmlspecialchars($project['type']) ?></span>
                    </div>
                    <h3 class="text-base font-black text-foreground leading-snug"><?= htmlspecialchars($project['name']) ?></h3>
                    <p class="mt-2 text-sm text-muted-foreground leading-relaxed flex-1"><?= htmlspecialchars($project['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= CUSTOMERS ================= -->
<section id="customers" class="py-16 lg:py-24 bg-muted/40 border-y border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-sm font-black tracking-widest uppercase text-primary">Current Customers</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-black text-foreground tracking-tight">Trusted by leading organizations</h2>
            <p class="mt-4 text-muted-foreground">We support companies and projects that require dependable electrical expertise.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($customers as $customer): ?>
            <div class="landing-card bg-card border border-border rounded-2xl p-3 flex items-center justify-center min-h-[104px]">
                <span class="w-full h-full flex items-center justify-center bg-white rounded-xl px-3 py-2">
                    <img src="<?= $customer['img'] ?>" alt="<?= htmlspecialchars($customer['name']) ?>"
                         class="max-h-14 w-auto object-contain" loading="lazy"
                         title="<?= htmlspecialchars($customer['name']) ?>">
                </span>
            </div>
            <?php endforeach; ?>
            <div class="landing-card rounded-2xl p-4 flex flex-col items-center justify-center gap-1 min-h-[104px] bg-primary text-primary-foreground border border-primary/30">
                <span class="text-lg font-black">20+</span>
                <span class="text-[11px] font-bold text-center text-primary-foreground/80 leading-tight">Happy customers<br>and counting</span>
            </div>
        </div>
    </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact" class="py-16 lg:py-24 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-sky-600 via-cyan-700 to-sky-800 p-8 md:p-10 text-white border border-sky-500/30">
                <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-16 -left-16 w-56 h-56 rounded-full bg-white/5 blur-2xl"></div>
                <div class="relative">
                    <span class="text-sm font-black tracking-widest uppercase text-white/80">Contact Us</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-black">Let's power your next project</h2>
                    <p class="mt-4 text-white/85 leading-relaxed max-w-xl">
                        Contact Thiengtham Electric for electrical equipment supply, installation,
                        network setup, or CCTV solutions.
                    </p>
                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="font-bold text-sm">Address</div>
                                <div class="text-white/85 text-sm">Ban Tanmexay, Xaythani District, Vientiane</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0"><i class="fas fa-phone"></i></div>
                            <div>
                                <div class="font-bold text-sm">Phone</div>
                                <a href="tel:+8562022234098" class="text-white/85 text-sm hover:text-white">+856 20 2223 4098</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="font-bold text-sm">Email</div>
                                <a href="mailto:thiengtham2016@gmail.com" class="text-white/85 text-sm hover:text-white break-all">thiengtham2016@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="tel:+8562022234098" class="inline-flex items-center gap-2 bg-white text-sky-700 font-black px-6 py-3 rounded-xl hover:bg-sky-50 transition-all">
                            <i class="fas fa-phone"></i> Call now
                        </a>
                        <a href="mailto:thiengtham2016@gmail.com" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 border border-white/25 font-bold px-6 py-3 rounded-xl transition-all">
                            <i class="fas fa-envelope"></i> Email us
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-card border border-border rounded-[2rem] p-8 md:p-10 shadow-sm flex flex-col">
                <img src="<?= $asset('logo_main.jpeg') ?>" alt="Thiengtham Electric"
                     class="w-32 object-contain mb-6" width="900" height="538" loading="lazy">
                <h3 class="text-2xl font-black text-foreground">Need electrical products?</h3>
                <p class="mt-3 text-muted-foreground leading-relaxed">
                    Browse our online shop for available products, or reach out for project and
                    B2B electrical equipment needs.
                </p>
                <div class="mt-8 grid sm:grid-cols-2 gap-4">
                    <a href="<?= url('/shop') ?>" class="landing-card border border-border rounded-2xl p-5 hover:bg-muted/40 block">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-4"><i class="fas fa-store"></i></div>
                        <div class="font-black text-foreground">Shop Products</div>
                        <div class="text-sm text-muted-foreground mt-1">View available products online.</div>
                    </a>
                    <a href="<?= url('/products') ?>" class="landing-card border border-border rounded-2xl p-5 hover:bg-muted/40 block">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-4"><i class="fas fa-box"></i></div>
                        <div class="font-black text-foreground">All Products</div>
                        <div class="text-sm text-muted-foreground mt-1">Search and filter the catalog.</div>
                    </a>
                </div>
                <div class="mt-auto pt-8">
                    <div class="p-5 rounded-2xl bg-muted/50 border border-border">
                        <div class="text-sm font-bold text-foreground mb-1 flex items-center gap-2">
                            <i class="fas fa-clock text-primary"></i> Business hours / inquiries
                        </div>
                        <div class="text-sm text-muted-foreground">For quotations, project inquiries, or product availability, contact us by phone or email.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
