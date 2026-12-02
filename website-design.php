<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Design Company | Custom, Mobile-Friendly Web Design</title>
    <meta name="description"
        content="Iynix Digital is a website design company that creates clean, mobile-friendly websites built around your customers, so visitors can contact you, book a service, or buy.">
    <link href="assets/vendor/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/font-size.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/services.css">
    <link rel="stylesheet" href="assets/css/svc.css">
    <link rel="stylesheet" href="assets/css/fz.css">
</head>

<body class="service-page">

    <!-- Header  -->
    <?php include_once 'assets/include/navbar.php';?>

    <div class="font-inter">

    <!-- Hero Section -->
    <section class="main-banner svc-hero fz-hero" style="--hero-h:898px;--h1:52px;--hero-pt:164px;--hero-w:845px;background-image: linear-gradient(90deg, #000 0%, rgba(0, 0, 0, .96) 39%, rgba(0, 0, 0, .4) 70%, rgba(0, 0, 0, .02) 100%), url('assets/images/services/website-design/hero.webp');">
        <div class="container d-flex overflow-h flex-column flex-md-column flex-lg-row">
            <div class="d-flex flex-column justify-content-center hero-banner-text" style="max-width: 777px;">
                <h1 class="my-3 dt text-light h1-sm fw-bold">Get Design That Works for Your Business With <span class="text-crimson">Professional Website Design Company</span></h1>
                <p class="fw-medium text-light">A website should do more than look good. It should help people understand your business, find the information they need, and take the next step.</p>
                <p class="fw-medium text-light">Our website design services are built around how your customers use a website. We create clean, useful, mobile-friendly websites that represent your brand and make it easy for visitors to contact you, book a service, or make a purchase.</p>
                <div class="d-flex gap-3 flex-wrap mt-5">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#hsFormModal" style="width: fit-content;">Get a Free Website Consultation</button>
                    <button type="button" class="btn btn-primary accent" data-bs-toggle="modal" data-bs-target="#hsCalendarModal">Talk to a Web Design Expert</button>
                </div>
            </div>
        </div>
    </section>

    <?php $brands_variant = 'ec'; include 'assets/include/brands-loop.php'; unset($brands_variant, $brands_heading_pre, $brands_heading_hi, $brands_subheading); ?>

    <!-- Is Your Website Doing Enough for Your Business? -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700 text-center">Is Your Website Doing Enough for <span class="text-crimson">Your Business?</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut text-center">You may have a website, but that does not always mean it is helping your business.</p><p class="fz-t18 fz-w400 fz-mut text-center">Visitors can leave quickly when a site is hard to navigate, slow on mobile, or unclear about what the business offers.</p><p class="fz-t18 fz-w400 fz-mut text-center">Look at your website and see if you have any of these problems:</p></div>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Outdated website design</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Confusing navigation</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Slow page loading</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Poor mobile experience</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Too much information on one page</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Weak calls to action</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Difficult contact forms</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Inconsistent branding</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Poor page structure</p></div></div><div class="fz-f fz-h fz-fill fz-n2" style="--g:24px"><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Outdated content</p></div><div class="fz-f fz-h fz-pad fz-ac fz-fill fz-n2 fz-inline" style="--g:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><span class="fz-ico"><img src="assets/images/icons/svc/alert1.svg" alt="" style="width:24px;height:24px"></span><p class="fz-t16 fz-w700">Pages that do not guide visitors anywhere</p></div></div></div>
            <div class="fz-f fz-v fz-pad fz-fill" style="--g:24px;--vg:24px;background:rgba(216,31,40,0.07);border:1px solid #d81f28;border-radius:6px;--pt:20px;--pr:20px;--pb:20px;--pl:20px"><p class="fz-t16 fz-w700">A good website should make things easier for your visitors.</p></div>
        </div>
    </section>

    <!-- A Website Design Company That Understands Your Goals -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">A Website Design Company That <span class="text-crimson">Understands Your Goals</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">Every business has a different reason for having a website.</p><p class="fz-t18 fz-w400 fz-mut">An online store needs to make shopping simple. A service business needs to generate enquiries. A B2B company may need detailed product and service information.</p><p class="fz-t18 fz-w400 fz-mut">As a website design company, we first understand what you want the website to achieve. Then we plan the pages and design around that goal.</p></div>
            <div class="fz-f fz-v fz-pad fz-fill" style="--g:24px;--vg:24px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t24 fz-w800">Our web design company works on:</h3><div class="fz-f fz-h fz-fill fz-n2" style="--g:24px"><div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><ul class="fz-list" style="--g:16px"><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Website planning</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Page layouts</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Landing pages</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>eCommerce design</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Conversion-focused pages</span></li></ul></div><div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><ul class="fz-list" style="--g:16px"><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>UI/UX design</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Mobile design</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Website redesign</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Responsive design</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Website development</span></li></ul></div></div></div>
        </div>
    </section>
    <!-- Our Shopify Web Design Metrics -->
    <section class="section-gap fz-sec svc-dark fz-dark">
        <div class="new-container fz-v" style="--g:56px;--vg:56px">
            <div class="fz-f fz-v fz-ac fz-fill" style="--g:16px;--vg:16px"><h2 class="fz-t40 fz-w700 text-center">Our <span class="text-crimson">Shopify Web Design </span>Metrics</h2><p class="fz-t18 fz-w600 fz-soft text-center">We focus on website improvements linked to business performance.</p></div>
            <div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-ac fz-fill" style="--g:16px;--vg:16px;background:#1e1e1e;border:1px solid #262626;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h2 class="fz-t32 fz-w800 text-crimson text-center fz-fs" style="--fs:36px"><span class="text-crimson">$50M+</span></h2><p class="fz-t14 fz-w700 text-white text-center">Ecommerce Revenue Generated</p></div><div class="fz-f fz-v fz-pad fz-ac fz-fill" style="--g:16px;--vg:16px;background:#1e1e1e;border:1px solid #262626;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h2 class="fz-t32 fz-w800 text-crimson text-center fz-fs" style="--fs:36px"><span class="text-crimson">10M+</span></h2><p class="fz-t14 fz-w700 text-white text-center">Qualified Shoppers Reached</p></div><div class="fz-f fz-v fz-pad fz-ac fz-fill" style="--g:16px;--vg:16px;background:#1e1e1e;border:1px solid #262626;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h2 class="fz-t32 fz-w800 text-crimson text-center fz-fs" style="--fs:36px"><span class="text-crimson">500+</span></h2><p class="fz-t14 fz-w700 text-white text-center">Ecommerce Campaigns Managed</p></div><div class="fz-f fz-v fz-pad fz-ac fz-fill" style="--g:16px;--vg:16px;background:#1e1e1e;border:1px solid #262626;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h2 class="fz-t32 fz-w800 text-crimson text-center fz-fs" style="--fs:36px"><span class="text-crimson">500+</span></h2><p class="fz-t14 fz-w700 text-white text-center">Ecommerce Campaigns Managed</p></div></div>
        </div>
    </section>

    <!-- Why Invest in Professional Website Design Services? -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">Why Invest in Professional Website <span class="text-crimson">Design Services?</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">Your website can be one of the first things a potential customer sees. A confusing or outdated site can make a poor impression before you ever get the chance to speak with them.</p><p class="fz-t18 fz-w400 fz-mut">Good website design can help you:</p></div>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Make a strong first impression</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Build trust with new visitors</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Explain your services clearly</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Guide visitors to take action</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Generate more enquiries and leads</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Support your SEO efforts</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Work well on every device</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Present a consistent brand</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Make future updates easier</p></div></div></div>
            <p class="fz-t18 fz-w400 fz-mut">You do not need to add every new design trend. You need a website that makes sense to the people visiting it.</p>
        </div>
    </section>

    <!-- Our Web Design Services -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">Our Web <span class="text-crimson">Design Services</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Custom Website Design</h3><p class="fz-t16 fz-w400 fz-mut">Our web design services start with your business rather than a fixed template.</p><p class="fz-t16 fz-w400 fz-mut">We create custom layouts for:</p><p class="fz-t16 fz-w400 fz-mut">Business websites<br>Corporate websites<br>Service websites<br>Startup websites<br>Portfolio websites<br>Landing pages<br>Membership websites<br>Enterprise websites</p><p class="fz-t16 fz-w400 fz-mut">The pages and layout are planned around your audience, content, and goals.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">UI/UX Web Design</h3><p class="fz-t16 fz-w400 fz-mut">A website can look great and still be difficult to use. That is why we look at both appearance and usability.</p><p class="fz-t16 fz-w400 fz-mut">Our web design agency works on:</p><p class="fz-t16 fz-w400 fz-mut">User journeys<br>Wireframes<br>Page structure<br>Navigation<br>Interface design<br>Prototypes<br>Mobile UX<br>Usability</p><p class="fz-t16 fz-w400 fz-mut">We want visitors to know where they are and what they can do next.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Website Redesign</h3><p class="fz-t16 fz-w400 fz-mut">If your current website feels old or no longer matches your business, a redesign can help.</p><p class="fz-t16 fz-w400 fz-mut">We review the existing site before making changes. This lets us keep useful parts while fixing areas that are causing problems.</p><p class="fz-t16 fz-w400 fz-mut">A website redesign can include:</p><p class="fz-t16 fz-w400 fz-mut">New page layouts<br>Updated visual design<br>Better navigation<br>Mobile improvements<br>Clearer calls to action<br>Better content structure<br>Faster pages<br>Improved user experience</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Responsive Website Design</h3><p class="fz-t16 fz-w400 fz-mut">People browse from different devices throughout the day. Your website needs to keep up.</p><p class="fz-t16 fz-w400 fz-mut">We create responsive layouts that adjust to smartphones, tablets, laptops, and desktop screens. Images, menus, columns, forms, and other elements are tested at different sizes.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Landing Page Design</h3><p class="fz-t16 fz-w400 fz-mut">A landing page should have a clear purpose.</p><p class="fz-t16 fz-w400 fz-mut">If you want more leads, product sales, signups, or bookings, we design the page around that action.</p><p class="fz-t16 fz-w400 fz-mut">Our landing page design services can support:</p><p class="fz-t16 fz-w400 fz-mut">Lead generation<br>Paid advertising<br>Product launches<br>Service campaigns<br>Newsletter signups<br>Event registrations<br>Special offers</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">eCommerce Website Design</h3><p class="fz-t16 fz-w400 fz-mut">Online shoppers want to find products quickly and complete their orders without unnecessary steps.</p><p class="fz-t16 fz-w400 fz-mut">Our eCommerce website design work covers:</p><p class="fz-t16 fz-w400 fz-mut">Product pages<br>Category pages<br>Product filters<br>Search<br>Shopping carts<br>Checkout<br>Promotions<br>Mobile shopping</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Website Development</h3><p class="fz-t16 fz-w400 fz-mut">Once the design is approved, it needs to become a working website.</p><p class="fz-t16 fz-w400 fz-mut">Our website development company handles the technical side of the project, including:</p><p class="fz-t16 fz-w400 fz-mut">Front-end development<br>Back-end development<br>CMS integration<br>Custom functionality<br>Forms<br>Third-party integrations<br>Responsive development<br>Testing</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Web Development</h3><p class="fz-t16 fz-w400 fz-mut">Our web development company can also help when you already have a design but need a team to build it.</p><p class="fz-t16 fz-w400 fz-mut">We can work with existing designs, improve current websites, or develop custom website features based on your requirements.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Website Optimization</h3><p class="fz-t16 fz-w400 fz-mut">A website can look good and still perform poorly.</p><p class="fz-t16 fz-w400 fz-mut">Our team can review areas such as:</p><p class="fz-t16 fz-w400 fz-mut">Page speed<br>Image sizes<br>Mobile performance<br>Navigation<br>Forms<br>Core Web Vitals<br>Technical issues<br>Conversion problems</p></div></div><div class="fz-f fz-h fz-fill fz-n1" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t20 fz-w800 fz-fs" style="--fs:21px">Website Maintenance</h3><p class="fz-t16 fz-w400 fz-mut">Websites change over time. You may need new pages, content updates, fixes, or new features.</p><p class="fz-t16 fz-w400 fz-mut">We can provide ongoing support for:</p><p class="fz-t16 fz-w400 fz-mut">Content updates<br>New pages<br>Bug fixes<br>Security updates<br>Performance checks<br>Feature changes<br>Technical support</p></div></div></div>
        </div>
    </section>

    <!-- Websites We Design -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">Websites <span class="text-crimson">We Design</span></h2>
            <p class="fz-t18 fz-w400 fz-mut">Our website design agency works on different types of websites depending on what a business needs.</p>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Business websites</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Corporate websites</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">eCommerce stores</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Service websites</p></div></div><div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Landing pages</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">SaaS websites</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Portfolio websites</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Membership websites</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Web applications</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Customer portals</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#f7f7f7;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Enterprise websites</p></div></div></div>
        </div>
    </section>

    <!-- Website Design for Different Industries -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">Website Design for <span class="text-crimson">Different Industries</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">The right website structure depends on the business and its customers.</p><p class="fz-t18 fz-w700 fz-mut">Our web design company works with businesses in:</p></div>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Healthcare</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Real Estate</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Education</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Finance</p></div></div><div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">E-commerce</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Manufacturing</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Construction</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Hospitality</p></div></div><div class="fz-f fz-h fz-fill fz-n4" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Technology</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Professional Services</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Retail</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Local Services</p></div></div></div>
        </div>
    </section>

    <!-- What Makes Website Design Good? -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">What Makes Website <span class="text-crimson">Design Good?</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">Good web design is not about filling every empty space.</p><p class="fz-t18 fz-w400 fz-mut">It is about helping visitors find what they need without making them think too much.</p></div>
            <div class="fz-f fz-v fz-pad fz-fill" style="--g:24px;--vg:24px;background:#ffffff;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><h3 class="fz-t24 fz-w800">We focus on:</h3><div class="fz-f fz-h fz-fill fz-n2" style="--g:24px"><div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><ul class="fz-list" style="--g:16px"><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Simple navigation</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Readable content</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Good spacing</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Mobile usability</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Fast loading</span></li></ul></div><div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><ul class="fz-list" style="--g:16px"><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Clear page structure</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Consistent branding</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Useful images</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Clear calls to action</span></li><li class="fz-t16 fz-w700"><span class="fz-ico"><img src="assets/images/icons/svc/check1.svg" alt="" style="width:16px;height:16px"></span><span>Accessible layouts</span></li></ul></div></div></div>
            <p class="fz-t18 fz-w400 fz-mut">Each page should have a purpose.</p>
        </div>
    </section>

    <!-- Choosing the Best Website Builders for Your Project -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">Choosing the Best Website Builders for <span class="text-crimson">Your Project</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">There are many website builders available, but the best option depends on what you need.</p><p class="fz-t18 fz-w400 fz-mut">For example, WordPress can be a good fit for content-heavy business websites. Shopify is often useful for eCommerce stores. Webflow can work well for businesses that want more control over the visual side of their website.</p></div>
            <div class="fz-f fz-v fz-fill" style="--g:24px;--vg:24px"><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">WordPress</p><p class="fz-t16 fz-w400 fz-mut">Flexible and easy to update. A strong choice for business websites, blogs, and content-heavy sites.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Shopify</p><p class="fz-t16 fz-w400 fz-mut">Built for selling online, with product management, payments, and checkout included.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Webflow</p><p class="fz-t16 fz-w400 fz-mut">Gives more control over visual design and interactions, with a built-in CMS.</p></div></div><div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">WooCommerce</p><p class="fz-t16 fz-w400 fz-mut">Adds eCommerce to WordPress for businesses that want content and products on one site.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Custom Builds</p><p class="fz-t16 fz-w400 fz-mut">For websites that need custom features, integrations, or workflows a builder cannot handle.</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:12px;--vg:12px;background:#ffffff;border-radius:6px;--pt:24px;--pr:24px;--pb:24px;--pl:24px"><p class="fz-t16 fz-w700">Headless CMS</p><p class="fz-t16 fz-w400 fz-mut">Separates content from the front end for fast, flexible websites and multi-channel publishing.</p></div></div></div>
            <p class="fz-t18 fz-w400 fz-mut">The goal is to choose a platform you can actually work with after the website launches.</p>
        </div>
    </section>

    <!-- How We Design and Build Your Website -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700 text-center">How We Design and Build <span class="text-crimson">Your Website</span></h2>
            <div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">01</h2></div><p class="fz-t18 fz-w800">Discovery</p><p class="fz-t16 fz-w400 fz-mut">We learn about your business, customers, goals, and what the website needs to achieve.<br><br>Business goals<br>Target audience<br>Competitor review<br>Website requirements</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">02</h2></div><p class="fz-t18 fz-w800">Planning and Sitemap</p><p class="fz-t16 fz-w400 fz-mut">We plan the pages, structure, and content so the website has a clear direction.<br><br>Sitemap<br>Page priorities<br>Content plan<br>Platform choice</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">03</h2></div><p class="fz-t18 fz-w800">Wireframes</p><p class="fz-t16 fz-w400 fz-mut">We lay out key pages so you can review the structure before visual design starts.<br><br>Page layouts<br>Navigation<br>Content placement<br>Calls to action</p></div></div>
            <div class="fz-f fz-h fz-fill fz-n3" style="--g:24px"><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">04</h2></div><p class="fz-t18 fz-w800">Visual Design</p><p class="fz-t16 fz-w400 fz-mut">We create the look of your website based on your brand.<br><br>Desktop designs<br>Mobile designs<br>Brand styling<br>Design approval</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">05</h2></div><p class="fz-t18 fz-w800">Development</p><p class="fz-t16 fz-w400 fz-mut">Our developers build the approved design as a fast, responsive website.<br><br>Responsive build<br>CMS setup<br>Forms and integrations<br>Basic SEO setup</p></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:16px;--vg:16px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:8px;--pt:32px;--pr:32px;--pb:32px;--pl:32px"><div class="fz-f fz-h fz-ac fz-fill fz-n2" style="--g:0px"><p class="fz-t14 fz-w700 text-crimson fz-fs" style="--fs:12px"><span class="text-crimson">Step</span></p><h2 class="fz-t32 fz-w800">06</h2></div><p class="fz-t18 fz-w800">Testing and Launch</p><p class="fz-t16 fz-w400 fz-mut">We test the website on different devices and browsers, then launch it and support you afterwards.<br><br>Device and browser testing<br>Speed checks<br>Launch<br>Post-launch support</p></div></div>
        </div>
    </section>

    <!-- Why Choose Iynix Digital as Your Web Design Agency? -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v fz-wide" style="--g:48px;--vg:48px">
            <div class="fz-f fz-h fz-n2" style="--g:24px;background:#ffffff;border-radius:20px"><div class="fz-img" style="--w:698px;aspect-ratio:698/857"><img src="assets/images/shared/photos/why-choose-team.webp" alt="" loading="lazy"></div><div class="fz-f fz-v fz-pad fz-fill" style="--g:24px;--vg:24px;--pt:80px;--pr:32px;--pb:0px;--pl:42px"><h2 class="fz-t48 fz-w700">Why Choose Iynix Digital as Your Web <span class="text-crimson">Design Agency?</span></h2><div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">Choosing a web design agency is about more than finding someone who can make attractive pages.</p><p class="fz-t18 fz-w400 fz-mut">You need a team that understands what the website needs to do.</p><p class="fz-t18 fz-w400 fz-mut">At Iynix, you get:</p></div><div class="fz-f fz-v fz-fill" style="--g:12px;--vg:12px"><p class="fz-t18 fz-w700">Experienced web designers</p><p class="fz-t18 fz-w700">UI/UX specialists</p><p class="fz-t18 fz-w700">Custom website design</p><p class="fz-t18 fz-w700">Responsive layouts</p><p class="fz-t18 fz-w700">Website development support</p><p class="fz-t18 fz-w700">SEO-friendly structure</p><p class="fz-t18 fz-w700">Conversion-focused thinking</p><p class="fz-t18 fz-w700">Experienced developers</p><p class="fz-t18 fz-w700">Clear communication</p><p class="fz-t18 fz-w700">Ongoing support</p></div></div></div>
        </div>
    </section>
    <!-- What Clients Say About Our Website Design Services -->
    <section class="section-gap fz-sec svc-grey">
        <div class="new-container fz-v" style="--g:48px;--vg:48px">
            <h2 class="fz-t48 fz-w700">What Clients Say About Our Website <span class="text-crimson">Design Services</span></h2>
            <div class="fz-f fz-v fz-fill" style="--g:16px;--vg:16px"><p class="fz-t18 fz-w400 fz-mut">Businesses come to us for different reasons. Some need a new website. Others have an existing website that no longer represents their brand or brings the results they expect.</p><p class="fz-t18 fz-w400 fz-mut">(Add client testimonials, website screenshots, case studies, and results)</p></div>
            <div class="fz-img" style="--w:1280px;aspect-ratio:1280/540;border-radius:8px"><img src="assets/images/services/website-design/clients.webp" alt="" loading="lazy"></div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <?php
    $testimonials_heading = '<span class="text-crimson">What Clients Say</span> About Our Website Design Services?';
    $testimonials_subheading = 'Some businesses need a new website. Others have one that no longer represents their brand or brings the results they expect. See what they said!';
    $testimonials_bg = 'grey';
    $testimonials_layout = 'cards';
    include 'assets/include/testimonials.php';
    unset($testimonials_layout);
    unset($testimonials_heading, $testimonials_subheading, $testimonials_bg);
    ?>

    <!-- Ready for a Website That Works Better? -->
    <section class="section-gap fz-sec">
        <div class="new-container fz-v fz-wide" style="--g:48px;--vg:48px">
            <div class="fz-f fz-v fz-pad fz-ac" style="--g:32px;--vg:32px;background:linear-gradient(45deg, rgba(216,31,40,.10) 0%, #f7f7f7 31%, #f7f7f7 47%, rgba(216,31,40,.10) 100%);--pt:100px;--pr:240px;--pb:100px;--pl:240px"><div class="fz-img" style="--w:102px;aspect-ratio:102/102"><img src="assets/images/shared/cta/Frame.svg" alt="" loading="lazy"></div><h2 class="fz-t48 fz-w700 text-center">Ready for a Website That <span class="text-crimson">Works Better?</span></h2><h3 class="fz-t20 fz-w500 text-center fz-fs" style="--fs:22px">Your website should help people understand your business and make the next step simple.</h3><h3 class="fz-t20 fz-w500 text-center fz-fs" style="--fs:22px">If you need a new website or want to improve an existing one, our website design company can help you plan, design, and build it.</h3><div class="fz-f fz-h fz-jc fz-n2" style="--g:24px"><button type="button" class="btn fz-btn fz-btn-solid" data-bs-toggle="modal" data-bs-target="#hsFormModal">Get a Free Website Consultation</button><button type="button" class="btn fz-btn fz-btn-outline" data-bs-toggle="modal" data-bs-target="#hsCalendarModal">Schedule a Consultation</button></div></div>
        </div>
    </section>

    <!-- FAQs Section -->
    <?php
    $faq_heading_pre = 'Frequently Asked Questions About ';
    $faq_heading_hi = 'Website Design';
    $faq_items = [
        [
            'q' => 'What does a website design company do?',
            'a' => 'A website design company plans, designs, and often builds websites. This includes understanding your goals, planning pages, designing layouts for desktop and mobile, and turning the design into a working website.',
        ],
        [
            'q' => 'How much does a website design cost?',
            'a' => 'The cost depends on the number of pages, features, integrations, and whether you need custom design or development. We share a clear quote after understanding your requirements.',
        ],
        [
            'q' => 'How long does it take to design a website?',
            'a' => 'Most projects depend on the size of the website and how quickly content and feedback are available. We provide a timeline with clear milestones after the discovery stage.',
        ],
        [
            'q' => 'Will my website be mobile-friendly?',
            'a' => 'Yes. Every website we design is responsive and tested on phones, tablets, laptops, and desktops.',
        ],
        [
            'q' => 'Which platform should I use for my website?',
            'a' => 'It depends on your needs. WordPress suits content-heavy business websites, Shopify suits online stores, and Webflow suits businesses that want more visual control. We recommend the platform that fits how you will manage the site.',
        ],
        [
            'q' => 'Do you design websites with SEO in mind?',
            'a' => 'Yes. We plan page structure, headings, URLs, internal links, and metadata so your website has a strong foundation for search.',
        ],
        [
            'q' => 'Can you redesign my existing website?',
            'a' => 'Yes. We review your current website, keep what works, and improve the design, structure, mobile experience, and conversion paths.',
        ],
        [
            'q' => 'Do you provide website maintenance after launch?',
            'a' => 'Yes. We offer ongoing support for content updates, new pages, bug fixes, security updates, and performance checks.',
        ],
    ];
    include 'assets/include/faq.php';
    unset($faq_heading_pre, $faq_heading_hi, $faq_items);
    ?>

    </div>

    <!-- FORM POP_UP -->
    <div class="modal fade" id="hsFormModal" tabindex="-1" aria-hidden="true" style="overflow: scroll;">
        <div class="modal-dialog modal-dialog-centered" style="max-width:700px;">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-body p-0">
                    <iframe src="https://api.leadconnectorhq.com/widget/form/eSQBrTOEcfeR6MjmuMQC"
                        style="width:100%; height:650px; border:none; position:relative; z-index:999999;"
                        title="New Website Form">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- FORM POP_UP -->

    <!-- Calendar popup -->
    <div class="modal fade" id="hsCalendarModal" tabindex="-1" aria-hidden="true" style="overflow: scroll;">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-body p-0" style="min-height:700px;">
                    <iframe src="https://api.leadconnectorhq.com/widget/booking/6hGo9fBmoPVyeTsoYtNm"
                        style="width:100%; min-height:700px; border:none; overflow:hidden;" scrolling="scrolling"
                        title="Booking Calendar">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Calendar popup -->

    <script src="assets/vendor/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/js/main.js"></script>

    <?php include_once 'assets/include/footer.php';?>
</body>

</html>
