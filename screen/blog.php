<style>
/* General Styling for the Cards */
#blog_page .blog-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    /* Reduced space between cards */
    background-color: #fff;
    transition: transform 0.3s ease;
    height: 380px;
    /* Ensure all cards have the same height */
    display: flex;
    flex-direction: column;
    /* Stack the image, title, description, and button */
}

#blog_page .blog-card:hover {
    transform: translateY(-5px);
    /* Slight hover effect */
}

#blog_page .blog-card img {
    width: 100%;
    height: 180px;
    /* Fixed height for the image */
    object-fit: cover;
    /* Ensures the image properly fits the area */
}

#blog_page .blog-card .card-body {
    padding: 15px;
    flex-grow: 1;
    /* Allow the body to take up the remaining space */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

#blog_page .blog-card .card-title {
    font-size: 18px;
    font-weight: bold;
    margin: 15px 0 10px;
    /* Added margin to separate title from content */
    line-height: 1.3;
}

#blog_page .blog-card .card-description {
    font-size: 14px;
    color: #555;
    margin-bottom: 15px;
    /* Reduced margin for description */
    flex-grow: 1;
    /* Make sure description grows to fill space if needed */
    line-height: 1.4;
}

#blog_page .blog-card .btn-see-more {
    text-decoration: none;
    background-color: #872642;
    color: #fff;
    padding: 10px 15px;
    border-radius: 5px;
    font-weight: bold;
    text-align: center;
    transition: background-color 0.3s ease;
}

#blog_page .blog-card .btn-see-more:hover {
    background-color: rgb(253, 254, 255);
    color: #000;
    border: 1px solid #d5d5d5;
}

/* Blog Section Layout */
#blog_page .blogsection {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    /* Reduced gap between cards */
    justify-content: space-between;
}

/* 4 Cards in a Row for Larger Screens */
#blog_page .col-md-3,
#blog_page .col-sm-12 {
    flex: 0 0 25%;
    /* 4 cards per row on large screens */
    max-width: 24%;
}

/* Medium screens (2 cards per row) */
@media screen and (max-width: 1000px) {

    #blog_page .col-md-3,
    #blog_page .col-sm-12 {
        flex: 0 0 35%;
        /* 2 cards per row */
        max-width: 35%;
    }
}

/* Mobile screens (1 card per row) */
@media screen and (max-width: 770px) {

    #blog_page .col-md-3,
    #blog_page .col-sm-12 {
        flex: 0 0 100%;
        /* 1 card per row on mobile */
        max-width: 100%;
    }
}

/* Section 'See More' Button Styling */
#blog_page .see-more-section {
    text-align: center;
    margin-top: 30px;
}

#blog_page .see-more-section a {
    background-color: #872642;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    font-size: 18px;
    font-weight: bold;
    text-decoration: none;
    transition: background-color 0.3s ease-in-out !important;
}

#blog_page .see-more-section a:hover {
    background-color: rgb(253, 254, 255);
    color: #000;
    border: 1px solid #d5d5d5;
}
</style>



<section id="blog_page">
    <div class="container">
        <div class="row align-items-center pt-40 pb-1 p-relative fix">
            <div class="col-lg-12">
                <div class="section-title center-align mb-50 text-center wow fadeInDown animated"
                    data-animation="fadeInDown" data-delay=".4s">
                    <h5>News & Blogs</h5>
                    <h2>Latest Blog Updates</h2>
                </div>
            </div>
        </div>

        <div class="row blogsection">
            <?php
// Call API
$BlogapiUrl = API_HOST . "api/blog.php";
$BlogResponse = callApi($BlogapiUrl, "GET", ['HotelId' => $HotelId]);
$BlogResponseData = $BlogResponse['json'] ?? [];

if ($BlogResponseData && isset($BlogResponseData['status']) && $BlogResponseData['status'] === 'success') {
    $count = 0;
                foreach($BlogResponseData['data'] as $item){
                    if ($count >= 3) break;

                        $title     = $item['title'];
                        $slug      = $item['slug'];
                        $date      = !empty($item['addOn']) ? date("Y-m-d", strtotime($item['addOn'])) : "";
                        $shortDesc = $item['shortDes'];
                        $desc      = $item['description'];
                        $img       = !empty($item['image'])
                                        ? IMG_HOST . $item['image']
                                        : "img/blog/demo-img.png";
                        $link      = SITE . 'blog/?id=' . $slug;

                    echo '
                    <div class="col-md-3 col-sm-12">
                        <div class="blog-card">
                            <img src="' . $img . '" alt="' . $title . '">
                            <div class="card-body">
                                <h3 class="card-title">' . $title . '</h3>

                                <a href="' . $link . '" class="btn-see-more">Read More</a>
                            </div>
                        </div>
                    </div>
                    ';
                    $count++;
                }
            }
            ?>
        </div>

        <!-- See More Button at the Bottom of the Section -->
        <div class="see-more-section">
            <a href="<?= SITE ?>blog/" class="see-more-btn">See More Blogs</a>
        </div>
    </div>
</section>