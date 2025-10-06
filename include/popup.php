<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        padding-top: 100px;
        /* Location of the box */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content */
    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 30%;
    }

    /* The Close Button */
    .close {
        color: #aaaaaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        margin-top: -50px;
    }

    .close:hover,
    .close:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }

    $grey: #F5F5F5;
    $dark-grey: #323B40;

    $light-blue: #E0F5FF;
    $blue: #B9E5FE;
    $dark-blue: #00A5FA;

    $green: #B7E0DC;
    $dark-green: #019888;

    $lime: #C7E8C8;
    $dark-lime: #42B045;

    $yellow: #FFEEBA;
    $dark-yellow: #FF9901;

    $pink: #FABAD0;
    $dark-pink: #EF075F;

    $red: #FEC9C6;
    $dark-red: #FD3D08;

    @mixin color-div($color1, $color2) {
        background-color: $color1;
        color: $color2;
    }

    .container {
        padding: 2rem 0rem;
    }

    h4 {
        margin: 2rem 0rem;
    }

    .panel {
        border-radius: 4px;
        padding: 1rem;
        margin-top: 0.2rem;

        @include color-div($grey, $dark-grey);

        &.panel-blue {
            @include color-div($light-blue, $dark-blue);
        }

        &.panel-big-height {
            min-height: 150px;
        }
    }

    .item {
        border-radius: 4px;
        padding: 0.5rem;
        margin: 0.2rem;

        &.item-blue {
            @include color-div($blue, $dark-blue);
        }

        &.item-green {
            @include color-div($green, $dark-green);
        }

        &.item-lime {
            @include color-div($lime, $dark-lime);
        }

        &.item-yellow {
            @include color-div($yellow, $dark-yellow);
        }

        &.item-pink {
            @include color-div($pink, $dark-pink);
        }

        &.item-red {
            @include color-div($red, $dark-red);
        }

        &.item-big-width {
            min-width: 380px;
        }
    }
    </style>
</head>

<body>

    <!-- <h2>Modal Example</h2> -->

    <!-- Trigger/Open The Modal -->
    <!-- <button id="myBtn">Open Modal</button> -->
    <button type="button" class="theme-btn btn-style-two">
        <span class="btn-title" id="myBtn">Try For Free</span>
    </button>
    <!-- The Modal -->
    <div id="myModal" class="modal">


        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" id="exampleModalLabel">Create Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="modal-body">

                    <div class="form-group pb-4">
                        <label for="text">Full Name</label>
                        <input type="text" class="form-control" name="fullname">
                    </div>
                    <div class="form-group pb-4">
                        <label for="email1">Email address</label>
                        <input type="email" class="form-control" name="email1" aria-describedby="emailHelp">

                    </div>
                    <div class="form-group">
                        <label for="text">Mobile No</label>
                        <input type="phone" class="form-control" name="phone">
                    </div>
                </div>
                <div class="modal-footer border-top-0 d-flex justify-content-center">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>

    </div>

    <script>
    // Get the modal
    var modal = document.getElementById("myModal");

    // Get the button that opens the modal
    var btn = document.getElementById("myBtn");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks the button, open the modal 
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    </script>

</body>

</html>