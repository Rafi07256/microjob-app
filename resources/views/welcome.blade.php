<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="canonical" href="https://workupjob.com">    
     
    <meta charset="UTF-8">
    <meta name="language" content="English">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="cryptomus" content="763c2be7" />
    
    <title>Work Hub - Microjob site</title>
    <meta name="title" content="Microjob Site - workupjob.com">
    <meta name="description" content="Work Up Job is a leading micro job and freelancing marketplace. Connect with freelancers globally, find and hire contractors for remote work, order micro jobs, and get tasks done efficiently. Discover the best platform to earn money online and set filters to target your ideal freelancer. Experience seamless communication and quick job completion.">
    <meta name="keywords" content="microjob site, top microjob platform, earn money online, microjobs, easy online jobs, freelance services, remote work marketplace, global freelancing, marketplace for beginners, online income opportunities, budget freelancing services, find freelancers, hire contractors, freelance job site">
    
    <meta property="og:title" content="Microjob site - workupjob.com">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://workupjob.com/">
    <meta property="og:description" content="Work Up Job is a leading micro job and freelancing marketplace. Connect with freelancers globally, find and hire contractors for remote work, order micro jobs, and get tasks done efficiently. Discover the best platform to earn money online and set filters to target your ideal freelancer. Experience seamless communication and quick job completion.">
    <meta property="og:image" content="https://workupjob.com/assets/hmv1/images/x.png">

    <link rel="icon" type="image/x-icon" href="https://workupjob.com/assets/img/brand/green.png">

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- bootstrap css link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

    <link rel="stylesheet" href="https://workupjob.com/assets/hmv1/css/style.min.css" type="text/css">
    <link rel="stylesheet" href="https://workupjob.com/assets/hmv1/css/animation.min.css">
    <link rel="stylesheet" href="https://workupjob.com/assets/hmv1/css/responsive.min.css">

    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
    integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />

    <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;display=swap" />

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Poppins:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">

    <link rel='stylesheet' href='https://cdn.rawgit.com/michalsnik/aos/2.0.4/dist/aos.css'>

    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- AOS Animation link -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <meta name="google-adsense-account" content="ca-pub-9514143033817737">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9514143033817737"
     crossorigin="anonymous"></script>
     
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-179236773-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-179236773-1');
  </script>
  <style>
    .gateway-branding {
        width: 70%;
        margin: 10px;
    }
</style>
</head>

<body>
    
    <section class="my_navbar">

        <div class="container-fluid">
            <div class="row navbar_inner">
                <div class="col-6 p-0">

                    <div class="main_logo">
    <a href="{{ route('home') }}" style="text-decoration: none; display: flex; align-items: center;">
        <span style="font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 28px; color: #192250; letter-spacing: -1.5px; text-transform: uppercase;">
            WORK<span style="color: #20ac57;">HUB</span>
        </span>
    </a>
</div>
                </div>
                <div class="col-6 p-0">

                 <div class="navbar_right d-flex justify-content-end ">

                     <div class="skype_logo ">
                        <div class="nav_details">
                         <!-- <a href="https://workupjob.com/index.html" class="" aria-label="get in touch" rel="noopener">Our Content </a> !-->
                     </div>
                 </div>
                 <div class="skype_logo ">
                    <div class="nav_details">
                     <!--   <a href="https://workupjob.com/withdraw_live" class="" aria-label="get in touch" rel="noopener">&bull; Withdraw History</a> !-->
                    </div>
                </div>                 
                
                <div class="skype_logo ">
                    <div class="nav_details">
                        <a href="{{ route('contact') }}" class="" aria-label="get in touch" rel="noopener">Live Support </a>
                    </div>
                </div>

                <div class="skype_logo ">
                    <div class="nav_details">
                       <a href="{{ route('referral') }}" class="" aria-label="get in touch" rel="noopener">Referral Program </a> 
                   </div>
               </div>


                      <!-- <div class="skype_logo ">
                        <div class="nav_details">
                        <a href="https://workupjob.com/blog" class="" aria-label="get in touch" rel="noopener">Blog</a>
                        </div>
                    </div>!-->
                                     <div class="skype_logo ">
                        <div class="nav_details">
                           <a href="{{ route('register') }}" class="" aria-label="get in touch" rel="noopener">Register</a> 
                       </div>
                   </div>
                   <div class="nav_details">
                    <a href="{{ route('login') }}" class="" aria-label="get in touch" rel="noopener">Login</a> 
                    <i class="fa-solid fa-bars toggle_menu" data-toggle="modal"
                    data-target="#exampleModalCenter"></i> 
                </div>
                                
                
                
            </div>


            <br> 

        </div>


    </div>


</div>


<div class="modal fade nav_modal" id="exampleModalCenter" tabindex="-1" role="dialog"
aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content nav_modal-content" style="border-radius: 0 !important">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">
                <a href="https://workupjob.com" aria-label="logo" rel="noopener">

                    <img src="https://workupjob.com/assets/hmv1/images/y.png" alt="logo" loading="lazy" />
                    
                    
                    
                    
                </a>
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <img src="https://workupjob.com/assets/hmv1/images/modal_close.webp" loading="lazy" />
            </button>
        </div>
        <div class="modal-body">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="menus">

                            <a href="{{ route('home') }}" class="" aria-label="career" rel="noopener">Home</a>

                       <!--     <a href="https://workupjob.com/withdraw_live" class="" aria-label="work" rel="noopener">Withdraw History</a> !-->
                            <a href="{{ route('referral') }}" class="" aria-label="work" rel="noopener">Referral Program</a>
                            <a href="{{ route('contact') }}" class="" aria-label="work" rel="noopener">Live Support</a>
                            <a href="{{ route('register') }}" class="" aria-label="service" rel="noopener">Register</a>
                            <a href="{{ route('login') }}" class="" aria-label="about" rel="noopener">Login</a>
                            <a href="https://workupjob.com/reset-password" class="" aria-label="about" rel="noopener">Reset Password</a>
                            
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="nm_footer">©2025 WORK HUB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</section>




<!-- hero start -->
<style>

    ::selection {
        background: #FF9602;
        color: #fff;
    }

    .progress {
        height: 5px !important;
    }
    .technology {
        background-image: linear-gradient(#045696, #045696);
        height: auto;
    }
</style>
<title>Microjob Site
WORK UP JOB</title>
<title> Microjob Website Home WORK UP JOB</title>
<title> Microjob Website Home WORK UP JOB</title>
<title> Microjob Website Home WORK UP JOB</title>
<title>Make Money From Online Home WORK UP JOB</title>
<title> Earn Money Website Home WORK UP JOB</title>
<title> Micro freelanching Website Home WORK UP JOB</title>



<section class="hero">
    <div class="container">
        <div class="row hero_box">
            <div class="col-lg-7 hero_box">
                <div class="hero_left">
                    <h1 class="main_title" >Best Microjob & Freelancing Site to Make Money Online</h1>
                    <h4 class="hero_sub">
                      Small Gigs. Big Results.<br>
                      <ins><small>  <b> We are waiting for you !</ins></b></small>


                  </h4>
                  <div class="hero_btn">
                    <a href="{{ route('login') }}" class="" aria-label="Explore Our work" rel="noopener">Earn
                        Money<img src="https://workupjob.com/assets/hmv1/images/hero_arrow.webp" alt="hero" /></a>
                    </div><br>
                    
                </div>
            </div>



            <div class="col-lg-5">
                <div class="position-relative d-flex justify-content-center anim_box home_top_box">
                    <img src="https://workupjob.com/assets/hmv1/images/toparrow.png" class="square_img sq_3" loading="lazy"
                    alt="s_other" />
                    <img src="https://workupjob.com/assets/hmv1/images/leftarrow.png" class="square_img sq_4" loading="lazy"
                    alt="s_other" /> 

                    <div class="box-bg">
                        <img src="https://workupjob.com/assets/hmv1/images/Box-Bg.webp" class="img-fluid" alt="Box" loading="lazy"
                        width="800" height="520" />
                    </div>
                    <div class="box-1">
                        <img src="https://workupjob.com/assets/hmv1/images/Box-1.png" class="img-fluid" alt="Box" loading="lazy"
                        width="170" height="150" />
                    </div>
                    <div class="box-2">
                        <img src="https://workupjob.com/assets/hmv1/images/Box-2.png" class="img-fluid" alt="Box" loading="lazy"
                        width="200" height="200" />
                    </div>
                    <div class="box-3">
                        <img src="https://workupjob.com/assets/hmv1/images/Box-3.png" class="img-fluid" alt="Box" loading="lazy"
                        width="200" height="250" />
                    </div>
                    <div class="box-4">
                        <img src="https://workupjob.com/assets/hmv1/images/Box-4.png" class="img-fluid" alt="Box" loading="lazy" />
                    </div>
                    <div class="effect"></div>
                </div>
            </div>


        </div>

    </section>
    
    
        <section class="counter">



        <div class="container">



            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter_single" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                        <div class="cs_inner">
                            <div class="csi_icon mb-2">
                                <img src="https://workupjob.com/assets/hmv1/images/w.png" style="width: 64px;" alt="counter" loading="lazy" />
                            </div>
                            <div class="csi_info">
                                <h2>268742</h2>
                                <p>Job Posted</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter_single" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                        <div class="cs_inner">
                            <div class="csi_icon mb-2">
                                <img src="https://workupjob.com/assets/hmv1/images/u.png" style="width: 64px;" alt="counter" loading="lazy" />
                            </div>
                            <div class="csi_info">
                                <h2>1987130</h2>
                                <p>Total User</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter_single" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                        <div class="cs_inner">
                            <div class="csi_icon mb-2">
                                <img src="https://workupjob.com/assets/hmv1/images/t.png" style="width: 64px;" alt="counter" loading="lazy" />
                            </div>
                            <div class="csi_info">
                                <h2>134826751</h2>
                                <p>Task Done</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter_single" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                        <div class="cs_inner">
                            <div class="csi_icon mb-2">
                                <img src="https://workupjob.com/assets/hmv1/images/u111.png" style="width: 64px;" alt="counter" loading="lazy" />
                            </div>
                            <div class="csi_info">
                                <h2>2255363</h2>
                                <p>Paid</p>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div><br>



        </section>


                <section class="technology">
            <div class="container">


                <div class="row">
                    <div class="col-12 col-md-6" data-aos="fade-right" data-aos-duration="1000">
                        <div class="theme_title padding_top">
                            <h4 class="sub_title text-white">WORK UP JOB</h4>
                            <h5 class="title text-white">Recent Activity</h5>
                        </div>





                    </div>
                    <div class="col-md-6">
                        <div class="tech_boxes padding_top h-100">
                            <div class="tech_box_1">
                                <img src="https://workupjob.com/assets/hmv1/images/small_box.webp" class="img-fluid" alt="box" loading="lazy">
                            </div>
                            <div class="tech_box_2">
                                <img src="https://workupjob.com/assets/hmv1/images/midum_box.webp" class="img-fluid" alt="box" loading="lazy">
                            </div>
                            <div class="tech_box_3">
                                <img src="https://workupjob.com/assets/hmv1/images/large_box.webp" class="img-fluid" alt="box" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="language">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="language_inner">
                                <div class="card card-body" style="background-color:#e8faef">

                                                                  
                                 <a href="https://workupjob.com/job/268742" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>6 minutes ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Mehexxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">1 OF 11</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 9.09%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.070</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268738" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>39 minutes ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Md</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">56 OF 710</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 7.89%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.025</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268737" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>40 minutes ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Rohixxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">268 OF 318</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 84.28%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.020</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268734" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>52 minutes ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Raiyxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">3 OF 105</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 2.86%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.070</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268732" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>58 minutes ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            PARUxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">13 OF 14</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 92.86%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.070</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268731" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>1 hour ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            MOHAxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">2 OF 10</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 20%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.099</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268730" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>1 hour ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Vuboxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">0 OF 100</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 0%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.020</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268720" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>2 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            Elonxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">2652 OF 2981</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 88.96%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.028</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268716" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>3 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            MdRexxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">37 OF 40</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 92.5%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.028</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268703" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>5 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            MD Ixxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">2 OF 8</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 25%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.450</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268701" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>5 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            beonxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">135 OF 150</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 90%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.050</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268700" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>5 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            beonxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">126 OF 150</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 84%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.050</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268699" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>5 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            beonxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">148 OF 150</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 98.67%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.050</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                             
                                 <a href="https://workupjob.com/job/268698" class="job-item-container-a">
                                    <div class="job-item-container">

                                        <div class="text-right text-blue"><small>5 hours ago</small></div>
                                        <div style="padding: 2px;"><span class="btn btn-sm text-white mb-1" style="background-color: #20D27C;border-radius: 5px;">View <i class="fa-solid fa-eye"></i></span></div>
                                        <br>
                                        <div class="row" style="padding: 1px">
                                            <div class="col">

                                                <h5><span style="color:#192250;font-size: 11px;"> 

                                                    <b>
                                                                                                            beonxxxx</span></h5>
                                                </b>
                                            </div>

                                            <div class="col">
                                                <b>
                                                    <h6 style="width: 100%;text-align:center; font-size: 12px;">145 OF 150</h6>
                                                </b>

                                                <div class="progress progress-xs mb-0"
                                                style="width: 100%;margin-top: 3px">
                                                <div class="progress-bar bg-csyellow" role="progressbar"
                                                aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 96.67%;"></div>
                                            </div>
                                        </div>

                                        <div class="col text-center" style="color:#1D8348;font-size:17px;"><b>0.050</b></div></h5>
                                    </div>

                                </div>
                            </a>
                                                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="service">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="theme_title">
                    <h4 class="sub_title">We Provide Best</h4>
                    <h2 class="title">Services</h2>
                </div>
            </div>
        </div>
        <div class="service_card">
            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-easing="ease-out-cubic"
                data-aos-offset="100" data-aos-duration="500">
                <div class="card_box ps-2">
                    <a href="#" class="" aria-label="work"
                    rel="noopener">
                    <div class="card_body row">
                        <div class="mobile_icon icon  col-6 col-sm-12">
                            <img src="https://workupjob.com/assets/hmv1/images/www.png" alt="mobile" class="blue"
                            loading="lazy" />
                            <img src="https://workupjob.com/assets/hmv1/images/www1.png" alt="mobile" class="white"
                            loading="lazy" />
                        </div>
                        <div class="col-6 col-sm-12 mt-sm-2">
                            <h4>WORK</h4>
                        </div>
                        <ul class="list-items list-unstyled mt-3 mt-sm-2">
                            <li>Select jobs you like</li>
                            <li>Complete these tasks</li>
                            <li>Explore required tasks</li>
                            <li>Send required proofs</li> 
                        </ul>
                    </div>
                </a>
                <div class="home_service_card">
                    <img src="https://workupjob.com/assets/hmv1/images/home_service_card.webp" alt="home service"
                    class="img-fluid" loading="lazy" />
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-easing="ease-out-cubic"
        data-aos-offset="100" data-aos-duration="500">
        <div class="card_box ps-2">
            <a href="#" class="#web-development"
            aria-label="job" rel="noopener">

            <div class="card_body row">
                <div class="web_icon icon  col-6 col-sm-12">
                    <img src="https://workupjob.com/assets/hmv1/images/j2.png" alt="web" class="blue"
                    loading="lazy" />
                    <img src="https://workupjob.com/assets/hmv1/images/j.png" alt="web" class="white"
                    loading="lazy" />
                </div>
                <div class="col-6 col-sm-12  mt-sm-2">

                    <h4>
                        JOB
                    </h4>
                </div>
                <ul class="list-items list-unstyled mt-3 mt-sm-2">
                    <li>Post your job on your desire</li>
                    <li>Set requirements & Estimated Budget</li>
                    <li>Rate each task</li>
                    <li>Reach to Thousand workers</li>
                    
                </ul>
            </div>
        </a>
        <div class="home_service_card">
            <img src="https://workupjob.com/assets/hmv1/images/home_service_card.webp" alt="service" class="img-fluid"
            loading="lazy" />
        </div>
    </div>
</div>
<div class="col-lg-4 col-md-6 margin_top_991" data-aos="zoom-in-up" data-aos-easing="ease-out-cubic"
data-aos-offset="100" data-aos-duration="500">
<div class="card_box ps-2">
    <a href="#" class="" aria-label="WITHDRAW/DEPOSIT" rel="noopener">

        <div class="card_body row">
            <div class="ui_icon icon  col-6 col-sm-12">
                <img src="https://workupjob.com/assets/hmv1/images/wd1.png" alt="ui" class="blue"
                loading="lazy" />
                <img src="https://workupjob.com/assets/hmv1/images/wd.png" alt="ui" class="white"
                loading="lazy" />
            </div>
            <div class=" col-6 col-sm-12  mt-sm-2">
                <h4>EARN/DEPOSIT</h4>
            </div>
            <ul class="list-items list-unstyled mt-3 mt-sm-2">
                <li>Select Payment Method</li>
                <li>Set your amount</li>
                <li>Place your order</li>
                <li>Get Payment/Deposit Fund</li>
            </ul>
        </div>
    </a>
    <div class="home_service_card">
        <img src="https://workupjob.com/assets/hmv1/images/home_service_card.webp" alt="service" class="img-fluid"
        loading="lazy" />
    </div>
</div>
</div>
</div>
</div>
</div>
</section>
<!--

<section class="client_feedback">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="theme_title" data-aos="fade-right" data-aos-duration="2000">
                    <h4 class="sub_title">Why Choose Work Up Job</h4>
                    <h2 class="title">Our Team</h2>
                </div>

                <div id="demo" class="carousel slide" data-ride="carousel">
                   
                    <ul class="carousel-indicators my_indicators">
                        <li data-target="#demo" data-slide-to="0" class="active"></li>
                        <li data-target="#demo" data-slide-to="1"></li>
                        <li data-target="#demo" data-slide-to="2"></li>
                        <li data-target="#demo" data-slide-to="3"></li>
                        <li data-target="#demo" data-slide-to="4"></li>
                         <li data-target="#demo" data-slide-to="5"></li>
                          <li data-target="#demo" data-slide-to="6"></li>
                    </ul>

                   
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="carousel_info">
                                <div class="blockquote_icon">
                                    <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                    loading="lazy" />
                                </div>
                                <p>
                                  Welcom to Work Up Job .<br />
                                 I'm Tirtha .  I'm always trying to bring you something new. Stay tuned to our website & We will provide our best service.
                                </p>
                                <div class="blockquote_icon float_right">
                                    <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                    loading="lazy" />
                                </div>
                                <div class="profile_descp">
                                    <div class="profile_picture">
                                        <img src="https://workupjob.com/assets/hmv1/images/ceo1.jpg" alt="feedback"
                                        loading="lazy" />
                                    </div>
                                    <div class="profile_info">
                                        <h4 class="profile_name">Tirtha</h6>
                                            <p class="profile_designation">The chief executive officer Of Work UP Job</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel_info">
                                    <div class="blockquote_icon">
                                        <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                        loading="lazy" />
                                    </div>
                                    <p>
                                        
                                    </p>
                                    <div class="blockquote_icon float_right">
                                        <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                        loading="lazy" />
                                    </div>
                                    <div class="profile_descp">
                                        <div class="profile_picture">
                                            <img src="https://workupjob.com/assets/hmv1/images/Rifat.jpg" alt="feedback"
                                            loading="lazy" />
                                        </div>
                                        <div class="profile_info">
                                            <h4 class="profile_name">Md Nafis Fuad Rifat</h6>
                                                <p class="profile_designation">Chief Adviser</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="carousel_info">
                                        <div class="blockquote_icon">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <p>
                                            Proud to be part of Work Up Job team .

                                        </p>
                                        <div class="blockquote_icon float_right">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <div class="profile_descp">
                                            <div class="profile_picture">
                                                <img src="https://workupjob.com/assets/hmv1/images/devlo.jpg" alt="feedback"
                                                loading="lazy" />
                                            </div>
                                            <div class="profile_info">
                                                <h4 class="profile_name">Rakib Islam</h6>
                                                    <p class="profile_designation">Developer</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="carousel-item">
                                    <div class="carousel_info">
                                        <div class="blockquote_icon">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <p>
                                          I am committed to providing the fastest possible service to my clients .

                                        </p>
                                        <div class="blockquote_icon float_right">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <div class="profile_descp">
                                            <div class="profile_picture">
                                                <img src="https://workupjob.com/assets/hmv1/images/sabuj.jpg" alt="feedback"
                                                loading="lazy" />
                                            </div>
                                            <div class="profile_info">
                                                <h4 class="profile_name"> Sangit </h6>
                                                    <p class="profile_designation">Chief Customer Officer</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    
                                    
                                    
                                    <div class="carousel-item">
                                    <div class="carousel_info">
                                        <div class="blockquote_icon">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <p>
                                          I am tracking cash flow and financial planning as well as analyzing the company's financial strengths and weaknesses and proposing corrective actions.

                                        </p>
                                        <div class="blockquote_icon float_right">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <div class="profile_descp">
                                            <div class="profile_picture">
                                                <img src="https://workupjob.com/assets/hmv1/images/razibb.jpeg" alt="feedback"
                                                loading="lazy" />
                                            </div>
                                            <div class="profile_info">
                                                <h4 class="profile_name">Razib</h6>
                                                    <p class="profile_designation">Chief Financial Officer</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    
                                    
                                    <div class="carousel-item">
                                        <div class="carousel_info">
                                            <div class="blockquote_icon">
                                                <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                                loading="lazy" />
                                            </div>
                                            <p>We create amenities for those who need to comprise their business, thoughts, or dream at a low cost.
                                               </p>
                                            <div class="blockquote_icon float_right">
                                                <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                                loading="lazy" />
                                            </div>
                                            <div class="profile_descp">
                                                <div class="profile_picture">
                                                    <img src="https://workupjob.com/assets/hmv1/images/cmoo.jpg" alt="feedback"
                                                    loading="lazy" />
                                                </div>
                                                <div class="profile_info">
                                                    <h4 class="profile_name">Md Shariful Islam.</h6>
                                                        <p class="profile_designation">Chief Marketing Officer (CMO)</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                     
                                    <div class="carousel-item">
                                    <div class="carousel_info">
                                        <div class="blockquote_icon">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <p>
                                            I always check the Multiple User , Report section and take corrective action instantly .

                                        </p>
                                        <div class="blockquote_icon float_right">
                                            <img src="https://workupjob.com/assets/hmv1/images/blockquote_icon.webp" alt="blockquote"
                                            loading="lazy" />
                                        </div>
                                        <div class="profile_descp">
                                            <div class="profile_picture">
                                                <img src="https://workupjob.com/assets/hmv1/images/nayan.jpg" alt="feedback"
                                                loading="lazy" />
                                            </div>
                                            <div class="profile_info">
                                                <h4 class="profile_name">Mr, Nayan</h6>
                                                    <p class="profile_designation">The Chief Compliance Officer</p> !--> 
                                                </div> 
                                            </div>
                                        </div>
                                    </div> 

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>  


            <section class="connect_with_us">
                <div class="container">


                    <div class="row">
                        <div class="col-sm-12">
                            <div class="connect_with_us_inner" data-aos="zoom-in" data-aos-duration="500">
                                <div class="connect_us_info">
                                    <h2>YOU CAN EARN 5% MORE  BY REFERRAL</h2>
                                    <p>
                                       Hello sir, you can now earn more by referring your friends. You will get 5% commission from your referral’s Deposit & 5% from your referral’s each completed task.
                                   </p>




                                   <div class="connect_us_btn">
                                    <a href="https://workupjob.com/register" class="" aria-label="Contact with Our
                                    Expert" rel="noopener">Start Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.5/jquery.bxslider.js"></script>
        <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script> 







        <section class="service_section mt-5 mb-5">
            <div class="container">
              <div class="row">

                <div class="development_content ui_content mt-4" id="ux-design">
                  <div class="row">
                    <div class="col-12 col-md-7 col-lg-6 design_sec_padding">
                      <div class="row development_content_padding">
                        <div class="col-12 heading ">
                          <h4 class="">Download & Install Appy Now</h4>
                      </div>
                      <div class="col-6 heading ">

                      </div> 
                      <div class="col-12 ">
                          <div class="sub_content mt-4">
                            <p>Work up job Site is a Micro Job & freelance services marketplace where you can easily earn more money and also businesses can find and hire individual contractors to do some work remotely, order a micro job, communication and get tasks done quickly and is the best micro job site in the world where freelancers around the world directly connect with business owners and get hired. It helps you to earn money online.Set filters and target your ideal freelancer.</p>
                        </div>
                    </div>
                    <div class="col-12 ">
                      <div class="sub_content mt-4">
                        <div class="connect_us_btn">
                            <a href="https://appcity.com/app/com.workupjob.devekattor" class="" aria-label="Contact with Our
                            Expert" rel="noopener">Download Now</a>
                        </div>
                    </div>
                </div>




            </div>
        </div>
        <!-- Start single column-->
        <div class="col-md-6 col-lg-6 d-none d-md-block m-auto">

            <!-- Start single column-->

            <div class="feature-image">
                <div class="rotmate-image rotateme">
                    <img src="https://workupjob.com/assets/ref_depo/img/about/circle.png"  >

   <!-- <div class="col-md-5 col-lg-6 d-none d-md-block m-auto">
      <div class="ui_ux_img">
        <img src="https://workupjob.com/assets/hmv1/images/googleee.svg" class="w-100 float-right" alt="icon" loading="lazy"> 
    </div>!-->
</div>
</div>
</div>
</div></div></section>






<section class="Hiring_card">
    <div class="container">
      <div class="row">
        <div class="col-sm-5 hunred_991">
            <div class="card_box footer_card">
                <div class="card_body">
                    <p>So what are you waiting for?</p>
                    <h2>Find Great Work</h2>
                    <div class="footer_card_btn">
                        <a href="#" class="" aria-label="explore oppor" rel="noopener">Start Now
                            <img src="https://workupjob.com/assets/hmv1/images/arrow.webp" alt="arrow" loading="lazy" /></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 none_991"></div>
        </div>
    </div>

    <br>

</section>





<section class="footer">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 none_991"></div>
            <div class="col-sm-6 hunred_991">
                <div class="ft_social_info">
                    <div class="ft_social_title">
                        <h2>Follow us on</h2>
                    </div>
                    <div class="footer_social_icon">

                        <div class="social_icon" data-aos="zoom-in" data-aos-duration="500">
                            <a href="https://www.youtube.com/channel/UC_fPqTZz2Ls3yalOyuXKgbg?sub_confirmation=1" target="_blank" aria-label="Social Icon" rel="noopener"><img
                                src="https://workupjob.com/assets/hmv1/images/footer_social3.webp" alt="footer social"
                                loading="lazy" /></a>
                            </div>

                            <div class="social_icon" data-aos="zoom-in" data-aos-duration="500">
                                <a href="https://www.facebook.com/workupjobsupport" target="_blank" aria-label="Social Icon" rel="noopener"><img
                                    src="https://workupjob.com/assets/hmv1/images/footer_social6.webp" alt="facebook page"
                                    loading="lazy" /></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row margin_top">
                    <div class="col-md-4">
                        <div class="ft_single">
                            <div class="appligent_info">
                                <div class="logo d-flex">
                                    <a href="https://workupjob.com" aria-label="logo" rel="noopener"><img
                                        src="https://workupjob.com/assets/hmv1/images/y.png"  alt="logo" loading="lazy" ;/></a>
                                        <h2><b>WORK UP JOB</b></h2>
                                    </div>
                                    <p>
                                        Best Microjob & Freelance Site to <br> Make Money Online
                                    </p>
                                    <div style="color:white">
                                        <h4>Address:</h4>

                                        71-75 Shelton Street,<br> Covent Garden, London, <br>United Kingdom
                                    </div>
                                </div>


                            </div>
                        </div> 
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-3 col-xl-4">
                                    <div class="ft_single2">
                                        <div class="ft_single2_title">
                                         <h4>Company</h4> 
                                     </div>
                                     <div class="ft_single2_item">
                                        <div class="item">
                                            <a href="https://workupjob.com/about" class="" aria-label="About us" rel="noopener">About
                                            Us</a>
                                        </div>
                                        <div class="item">
                                            <a href="https://workupjob.com/privacy-policy" class="" aria-label="Work" rel="noopener">Privacy Policy</a>
                                        </div>
                                        <div class="item">
                                            <a href="https://workupjob.com/terms" class="" aria-label="Career" rel="noopener">Terms & Conditions</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-xl-4">
                                <div class="ft_single2">
                                    <div class="ft_single2_title">
                                        <h4>Services </h4>
                                    </div>
                                    <div class="ft_single2_item">
                                        <div class="item">
                                            <a href="https://workupjob.com/faq" class="" aria-label=" web design"
                                            rel="noopener">FAQ</a>
                                        </div>
                                        
                                        <div class="item">
                                            <a href="https://workupjob.com/refund-policy" class="" aria-label="ui/ux "
                                            rel="noopener">Refund Policy</a>
                                        </div>
                                        <div class="item">
                                            <a href="https://workupjob.com/cencellation" class="" aria-label="ui/ux "
                                            rel="noopener">Cencellation Policy</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 col-xl-4">
                                <div class="ft_single2">
                                    <div class="ft_single2_title">
                                        <h4>Support</h4>
                                    </div>
                                    <div class="ft_single2_item">
                                        <div class="item">
                                            <a href="https://workupjob.com/support" class="" aria-label="Contact" rel="noopener">Contact Us</a> 



                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>



        <div class="cursor d-flex justify-content-center align-items-center">
            <div class="dot"></div>
        </div>


        <section class="copyright">
            <div class="copyright_line">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">

                            <div class="footer_copyright text-center text-white">




                                <p>
                                    © 2025 WORK UP JOB All Rights Reserved.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 


        </section>

        <!--  <a href="#" class="scrollup" aria-label="scroll up" id="scroll-up"><i class="fa-solid fa-arrow-up"></i></a> !-->

        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script> 
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://workupjob.com/assets/hmv1/js/newscript.js"></script>

    </body>
    </html>
<!--             
                  <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script>
    (function($) {
      "use strict";
        $(function() {
          $(document).on("contextmenu",function(e) {
             return false;
          });
      });
      })(jQuery);
  </script>

    <script>
        (function($) {
      "use strict";
           document.onkeydown = function(e) {
          if(event.keyCode == 123) {
             return false;
          }
          if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
             return false;
          }
          if(e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
             return false;
          }
          if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
             return false;
          }
          if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
             return false;
          }
        }
      })(jQuery);
  </script> -->

