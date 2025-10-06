<style>
.desktop-model {
    display: block;
    bottom: 300px;
    position: fixed;
    text-align: center;
    width: 325px;
    z-index: 99999;
    height: 50px;
    right: -146px;
    transform: rotate(-90deg)
}

.mobile-model {
    display: none;
}

.desktop-sticky-btn-icon {
    background-color: #eb0d6c;
    color: #fff;
    padding: 6px;
}

.desktop-sticky-btn-contact {
    background-color: #6c4d83;
    color: #fff;
    padding: 3px;
    font-size: 20px;
}

@media only screen and (max-width: 768px) {
    .desktop-model {
        display: none;
    }

    .mobile-model {
        display: block;
        bottom: 0;
        position: fixed;
        text-align: center;
        width: 100%;
        z-index: 99999;
        height: 50px;
    }

    .mobile-sticky-btn-icon {
        background-color: #eb0d6c;
        color: #fff;
        padding: 10px
    }

    .mobile-sticky-btn-contact {
        background-color: #6c4d83;
        color: #fff;
        padding: 8px;
        font-size: 20px;
    }
}
</style>

<div class="desktop-model">
    <ul id="desktop-right">
        <li class="desktop-sticky-btn-icon" style="width:15%; background: #252525">
            <i class="fa fa-arrow-right" style="font-size:20px; transform: rotate(-90deg)"></i>
        </li>
    </ul>
    <ul id="desktop-left" style="display: inline-flex; width:100%">
        <li id="desktop-left-icon" class="desktop-sticky-btn-icon" style="width:15%; background: #252525">
            <i class="fa fa-arrow-right" style="font-size:20px; transform: rotate(90deg)"></i>
        </li>
        <li class="desktop-sticky-btn-icon" style="width:15%">
            <a href="https://wa.me/8178076344" target="_blank">
                <i class="fab fa-whatsapp" style="font-size:27px; color:#fff; transform: rotate(90deg)"></i>
            </a>
        </li>
        <li class="desktop-sticky-btn-contact" style="width:55%">
            <?php include('popup-right.php'); ?>
        </li>
        <li class="desktop-sticky-btn-icon" style="width:15%">
            <a href="tel:+918178076344" target="_blank">
                <i class="fas fa-phone" style="font-size:20px; color:#fff; transform: rotate(90deg)"></i>
            </a>
        </li>
    </ul>
</div>


<div class="mobile-model">
    <ul id="mobile-right">
        <li class="mobile-sticky-btn-icon" style="width:15%; background: #252525">
            <i class="fa fa-arrow-up" style="font-size:20px;"></i>
        </li>
    </ul>
    <ul id="mobile-left" style="display: inline-flex; width:100%" id="mobile-left">
        <li id="mobile-left-icon" class="mobile-sticky-btn-icon" style="width:15%; background: #252525">
            <i class="fa fa-arrow-down" style="font-size:20px"></i>
        </li>
        <li class="mobile-sticky-btn-icon" style="width:15%">
            <a href="https://wa.me/8178076344" target="_blank"><i class="fab fa-whatsapp"
                    style="font-size:27px; color:#fff"></i></a>
        </li>
        <li class="mobile-sticky-btn-contact" style="width:55%">
            <?php include('popup-bottom.php'); ?>
        </li>
        <li class="mobile-sticky-btn-icon" style="width:15%">
            <a href="tel:+91 8178076344" target="_blank"><i class="fas fa-phone"
                    style="font-size:23px; color:#fff"></i></a>
        </li>
    </ul>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<script>
//for desktop
$(document).ready(function() {
    $("#desktop-right").hide();
    $("#desktop-left").show();
    $("#desktop-right").click(function() {
        $("#desktop-right").hide();
        $("#desktop-left").show();
    });
    $("#desktop-left-icon").click(function() {
        $("#desktop-left").hide();
        $("#desktop-right").show();
    });
});


//for mobile
$(document).ready(function() {
    $("#mobile-right").hide();
    $("#mobile-left").show();
    $("#mobile-right").click(function() {
        $("#mobile-right").hide();
        $("#mobile-left").show();
    });
    $("#mobile-left-icon").click(function() {
        $("#mobile-left").hide();
        $("#mobile-right").show();
    });
});
</script>