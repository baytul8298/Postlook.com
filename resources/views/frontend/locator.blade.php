@extends('frontend.layouts.app')

@section('css')






    <style>
        /*@import url('https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');*/
        #team {
            background: #eee !important;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #108d6f;
            border-color: #108d6f;
            box-shadow: none;
            outline: none;
        }
        .btn-primary {
            color: #fff;
            background-color: #e62e03;
            border-color: #e62e03;
        }
        section {
            padding: 0 !important;
        }
        section .section-title {
            text-align: center;
            color: #e62e03;
            margin-bottom: 40px;
            font-size:23px;
            text-transform: uppercase;
        }
        #team .card {
            border: none;
            background: #ffffff;
        }
        .image-flip:hover .backside,
        .image-flip.hover .backside {
            -webkit-transform: rotateY(0deg);
            -moz-transform: rotateY(0deg);
            -o-transform: rotateY(0deg);
            -ms-transform: rotateY(0deg);
            transform: rotateY(0deg);
            /*border-radius: .25rem;*/
        }
        .image-flip:hover .frontside,
        .image-flip.hover .frontside {
            -webkit-transform: rotateY(180deg);
            -moz-transform: rotateY(180deg);
            -o-transform: rotateY(180deg);
            transform: rotateY(180deg);
        }
        .mainflip {
            -webkit-transition: 1s;
            -webkit-transform-style: preserve-3d;
            -ms-transition: 1s;
            -moz-transition: 1s;
            -moz-transform: perspective(1000px);
            -moz-transform-style: preserve-3d;
            -ms-transform-style: preserve-3d;
            transition: 1s;
            transform-style: preserve-3d;
            position: relative;
        }
        .frontside {
            position: relative;
            -webkit-transform: rotateY(0deg);
            -ms-transform: rotateY(0deg);
            z-index: 2;
            margin-bottom: 0px;
        }
        .backside {
            position: absolute;
            top: -60px;
            left: 0;
            /*background: white;*/
            -webkit-transform: rotateY(-180deg);
            -moz-transform: rotateY(-180deg);
            -o-transform: rotateY(-180deg);
            -ms-transform: rotateY(-180deg);
            transform: rotateY(-180deg);
            /*-webkit-box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);*/
            /*-moz-box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);*/
            /*box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);*/
        }
        .frontside,
        .backside {
            -webkit-backface-visibility: hidden;
            -moz-backface-visibility: hidden;
            -ms-backface-visibility: hidden;
            backface-visibility: hidden;
            -webkit-transition: 1s;
            -webkit-transform-style: preserve-3d;
            -moz-transition: 1s;
            -moz-transform-style: preserve-3d;
            -o-transition: 1s;
            -o-transform-style: preserve-3d;
            -ms-transition: 1s;
            -ms-transform-style: preserve-3d;
            transition: 1s;
            transform-style: preserve-3d;
        }
        .frontside .card,
        .backside .card {
            min-height: 312px;
        }
        .backside .card a {
            font-size: 18px;
            color: #e62e03 !important;
        }
        .frontside .card .card-title,
        .backside .card .card-title {
            color: #e62e03 !important;
        }
        .frontside .card .card-body img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
        }
        #card_id{
            padding-bottom: 0px !important;
            padding-top: 0px !important;
        }
    </style>

@endsection
@section('content')
    <div class="container mt-3">
        <nav class="breadcrumb-nav shape">
            <div class="container "style="background-color: red;">
                <ul class="breadcrumb " style="background-color: #c49191;">
                    <li><a><i class="d-icon-home breadicon"></i></a></li>
                    <i class="d-icon-home breadicon"></i>
                    <li style="color: #ffffff;">Showroom Locator</li>
                </ul>
            </div>
        </nav>
    </div>
    <section id="team">
        <div class="container">

            <div class="row">
                <!-- Team member -->
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/bosundhora.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Sharmin Electronics</h5>
                                        <p class="card-text">Shop- 46, Block -A, Level - 6</p>
                                        <p class="card-text">Basundhara Shopping Mall, Dhaka.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116861.04794746956!2d90.32052295820313!3d23.7506689!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8bcd681372b%3A0x5c2b8755e4327004!2sBashundhara%20City%20Shopping%20Complex!5e0!3m2!1sen!2sbd!4v1652951940833!5m2!1sen!2sbd"  style="border:0; height: 268px; width: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/sumienterprise.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Sumi Enterprise</h5>
                                        <p class="card-text">Shop- 46, Block -A, Level - 6</p>
                                        <p class="card-text">Chondrima Super Market, Dhaka.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7304.836261402534!2d90.38173163366693!3d23.732464411449868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b9185ec3b54d%3A0x8817c017549b5ca4!2sDisnie!5e0!3m2!1sen!2sbd!4v1652959029690!5m2!1sen!2sbd" style="border:0; height: 268px; width: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/maelectronics.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Maa Enterprise</h5>
                                        <p class="card-text">Shop- 15, MK Tower, 2nd Floor, </p>
                                        <p class="card-text">60 Mitford Road, Dhaka-1100.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7305.889498693779!2d90.398796!3d23.713667!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xd5d5f5d19f787baf!2sMa%20Enterprise!5e0!3m2!1sen!2sbd!4v1652959529695!5m2!1sen!2sbd" style="border:0; height: 268px; width: 280px;"" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/disinetrade.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Disnie Trade International</h5>
                                        <p class="card-text">Shop- G6, Ground Floor</p>
                                        <p class="card-text">Baitul Mukarram Market, Dhaka.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d467502.92218992196!2d90.10648414502371!3d23.734303750341887!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b93486e3f349%3A0xf5cc1d95a7f818f2!2sDisnie%20Trade%20International!5e0!3m2!1sen!2sbd!4v1652959793949!5m2!1sen!2sbd" style="border:0; height: 268px; width: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/disinebngladesh.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Disnie Bangladesh</h5>
                                        <p class="card-text">Shop- 46, 1st Floor</p>
                                        <p class="card-text">New Market City Complex, Dhaka-1205.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.3839301332173!2d90.37955131744384!3d23.733684699999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b99b999a9c3d%3A0x7ac16094581e7659!2sDisnie%20Bangladesh!5e0!3m2!1sen!2sbd!4v1652959967477!5m2!1sen!2sbd" style="border:0; height: 268px; width: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4" >
                    <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card"  style="margin-bottom: 20px !important; margin-top: 0px !important;">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{asset('public/map/bosundhora.png')}}" alt="card image"></p>
                                        <h5 class="card-title">Up Coming Showroom</h5>
                                        <p class="card-text">&nbsp;</p>
                                        <p class="card-text">&nbsp;</p>
                                    </div>
                                </div>
                            </div>
                            <div class="backside">
                                <div class="card">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116861.04794746956!2d90.32052295820313!3d23.7506689!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8bcd681372b%3A0x5c2b8755e4327004!2sBashundhara%20City%20Shopping%20Complex!5e0!3m2!1sen!2sbd!4v1652951940833!5m2!1sen!2sbd"  style="border:0; height: 268px; width: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>






                <!-- ./Team member -->
                <!-- Team member -->

                <!-- ./Team member -->
                <!-- Team member -->
            </div>
        </div>
    </section>



@endsection

@section('script')




@endsection
