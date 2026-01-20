<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom CSS for circular profile photo */
        .rounded-circle {
            border-radius: 50%;
        }
         /* Custom CSS for professional information */
         .professional-info-container {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .info-container input[type="date"]{
            width: 100%;
            border: 1px solid #ced4da;
            padding: 5px;
        }

        .professional-info-container input[type="text"],
        .professional-info-container input[type="date"],
        .professional-info-container textarea,
        .professional-info-container select {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .professional-info-container textarea {
            height: 100px;
        }

        .professional-info-container button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
        }
        body {
    background: #f5f5f5;
    margin-top: 20px;
}

.ui-w-80 {
    width : 80px !important;
    height: auto;
}

.btn-default {
    border-color: rgba(24, 28, 33, 0.1);
    background  : rgba(0, 0, 0, 0);
    color       : #4E5155;
}

label.btn {
    margin-bottom: 0;
}

.btn-outline-primary {
    border-color: #26B4FF;
    background  : transparent;
    color       : #26B4FF;
}

.btn {
    cursor: pointer;
}

.text-light {
    color: #babbbc !important;
}

.btn-facebook {
    border-color: rgba(0, 0, 0, 0);
    background  : #3B5998;
    color       : #fff;
}

.btn-instagram {
    border-color: rgba(0, 0, 0, 0);
    background  : #000;
    color       : #fff;
}

.card {
    background-clip: padding-box;
    box-shadow     : 0 1px 4px rgba(24, 28, 33, 0.012);
}

.row-bordered {
    overflow: hidden;
}

.account-settings-fileinput {
    position  : absolute;
    visibility: hidden;
    width     : 1px;
    height    : 1px;
    opacity   : 0;
}

.account-settings-links .list-group-item.active {
    font-weight: bold !important;
}

html:not(.dark-style) .account-settings-links .list-group-item.active {
    background: transparent !important;
}

.account-settings-multiselect~.select2-container {
    width: 100% !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.material-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.material-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.dark-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(255, 255, 255, 0.03) !important;
}

.dark-style .account-settings-links .list-group-item.active {
    color: #fff !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4E5155 !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}
    </style>
</head>

<body>
    <div class="container light-style flex-grow-1 container-p-y">
        <h4 class="font-weight-bold py-3 mb-4">
            Profile settings
        </h4>
        <div class="card overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links">
                        <a class="list-group-item list-group-item-action active" data-toggle="list"
                            href="#account-general">Personal Information</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list"
                            href="#account-change-password">Change password</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list"
                            href="#account-social-links">Posted Jobs</a>
                        
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="account-general">
                            <div class="card-body media align-items-center">
                                <img src="E:\xampp\htdocs\project\img\default.jpg" alt="Profile Photo" class="d-block rounded-circle ui-w-80">
                                <div class="media-body ml-4">
                                    <label class="btn btn-outline-primary">
                                        Upload profile photo
                                        <input type="file" class="account-settings-fileinput">
                                    </label> &nbsp;
                                    <button type="button" class="btn btn-default md-btn-flat">Reset</button>
                                    <div class="text-light small mt-1">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                </div>
                            </div>
                            <hr class="border-light m-0">
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Firstname</label>
                                    <input type="text" class="form-control mb-1" placeholder="Enter your Firstname">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Lastname</label>
                                    <input type="text" class="form-control" placeholder="Enter your Lastname">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">E-mail</label>
                                    <input type="text" class="form-control mb-1" placeholder="Enter your E-mail id">
                                    <div class="alert alert-warning mt-3">
                                        <p>To change your email address contact us at 
                                        <a href="mailto:freelanceleet123@gmail.com">freelanceleet123@gmail.com</a></p>
                                    </div>
                                </div>
                                <div class="form-group">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control"
                                    rows="5" placeholder="Share your Bio details here."></textarea>
                            </div>
                            <div class="form-group">
                                <div class="info-container">
                                <label for="Birthday">Birthday</label>
                                <input type="date" id="Birthday" name="Birthday">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <select class="custom-select">
                                    <option selected>INDIA</option>
                                    <option>SOUTHKOREA</option>
                                    <option>USA</option>
                                    <option>CANADA</option>
                                    <option>UK</option>
                                    <option>GERMANY</option>
                                    <option>FRANCE</option>
                                </select>
                            </div>
                            <hr class="border-light m-0">
                            <div class="card-body pb-2">
                                <h6 class="mb-4">Contacts</h6>
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" value="+0 (123) 456 7891">
                                </div>
                              
                            </div>
                            </div>
                        </div>
                         <div class="tab-pane fade" id="account-change-password">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Current password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">New password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Repeat new password</label>
                                    <input type="password" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Professional information begins here -->
                        <div class="tab-pane fade" id="account-info">
                            <div class="professional-info-container" style="background-color: white;">
                                <!-- Professional Information -->
                                <div class="container">
                                    <div class="info">
                                        <label for="title">Job Title:</label>
                                        <input type="text" id="title" name="title">
                                        <label for="description">Job Description:</label>
                                        <textarea id="description" name="description"></textarea>
                                        
                                        <!-- <div class="checkbox-container">
                                            <input type="checkbox" id="employed" name="employed">
                                            <label for="employed">I am currently working in this role.</label>
                                        </div> -->
                                        <form> 
                                            <!-- Radio buttons for budget type -->
                                            <div class="radio-group">
                                                <label>Budget Type:</label>
                                                <label><input type="radio" name="budget-type" value="hourly" onclick="showHourlyInputs()"> Hourly Rate</label>
                                                <label><input type="radio" name="budget-type" value="fixed" onclick="showFixedInput()"> Fixed Price</label>
                                            </div>
                                            <!-- Hourly rate inputs -->
                                            <div class="form-group hidden" id="hourly-inputs">
                                                <label for="hourly-from">Hourly Rate (From):</label>
                                                <div class="input-with-addon">
                                                    <input type="text" id="hourly-from" name="hourly-from">
                                                    <span>/hr</span>
                                                </div>
                                                <label for="hourly-to">Hourly Rate (To):</label>
                                                <div class="input-with-addon">
                                                    <input type="text" id="hourlyto" name="hourly-to">
                                                    <span>/hr</span>
                                                </div>
                                            </div>
                                            <!-- Fixed price input -->
                                            <div class="form-group hidden" id="fixed-input">
                                                <label for="fixedamount">Fixed Amount:</label>
                                                <input type="text" id="fixedamount" name="fixedamount">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Other tabs content -->
                        <div class="tab-pane fade" id="account-social-links">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Twitter</label>
                                    <input type="text" class="form-control" value="https://twitter.com/user">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Facebook</label>
                                    <input type="text" class="form-control" value="https://www.facebook.com/user">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Google+</label>
                                    <input type="text" class="form-control" value>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">LinkedIn</label>
                                    <input type="text" class="form-control" value>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Instagram</label>
                                    <input type="text" class="form-control" value="https://www.instagram.com/user">
                                </div>
                            </div>
                        </div>
                        
                        
                            
                        <div class="tab-pane fade" id="account-notifications">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-right mt-3">
            <button type="button" class="btn btn-primary">Save changes</button>&nbsp;
            <button type="button" class="btn btn-default">Cancel</button>
        </div>
    </div>
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
        function showHourlyInputs() {
            document.getElementById("hourly-inputs").classList.remove("hidden");
            document.getElementById("fixed-input").classList.add("hidden");
        }

        function showFixedInput() {
            document.getElementById("hourly-inputs").classList.add("hidden");
            document.getElementById("fixed-input").classList.remove("hidden");
        }
    </script>
</body>

</html>
