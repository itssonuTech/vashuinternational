<div class="modal fade" id="job_card" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Job Apply</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="inner-page">

                    <div class="spinners" id="loading">
                        <div class="spinner-border text-success" style="position: absolute; top: 45%; text-align: center;" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>

                    </div>


                    <div class="formpage">

                        <form>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="name-label" for="name">* Full Name: </label>
                                </div>
                                <div class="rightTab">
                                    <input autofocus type="text" name="name" id="name" class="input-field" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="email-label" for="email">* Email: </label>
                                </div>
                                <div class="rightTab">
                                    <input type="email" name="email" id="email" class="input-field" required placeholder="Enter your Email">
                                </div>
                            </div>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="number-label" for="age">* Age: </label>
                                </div>
                                <div class="rightTab">
                                    <input type="number" name="age" id="number" min="1" max="125" class="input-field" placeholder="Age">
                                </div>
                            </div>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="number-label" for="age">* Applying for the post: </label>
                                </div>
                                <div class="rightTab">
                                    <input type="text" name="position" rows="4" id="number" min="1" max="125" class="input-field" placeholder="Mention the post you are applying for">
                                </div>
                            </div>

                            <div class="rowTab">
                                <div class="labels">
                                    <label id="number-label" for="textbox_1615293581686" required="">Attach your photo*</label>
                                </div>
                                <div class="rightTab">
                                    <input data-max-size="500k" rows="4" id="textbox_1615293581686" class="input-field" name="photo" required="" type="file" value="">
                                </div>


                            </div>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="number-label" for="textbox_1615293581686" required="">Attach your CV*</label>
                                </div>
                                <div class="rightTab">
                                    <input data-max-size="500k" rows="4" id="textbox_1615293581686" class="input-field" name="cv" required="" type="file" value="">
                                </div>


                            </div>
                            <div class="rowTab">
                                <div class="labels">
                                    <label id="number-label" for="age">* Enter your message: </label>
                                </div>
                                <div class="rightTab">
                                    <input type="text" name="comment" class="input-field">
                                </div>
                            </div>



                            <div id="wrapper">
                                <button id="submit" class="btnsumit" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>