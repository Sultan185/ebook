
@props(['route'])
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content"
        style="border-radius: 28px; width: auto; height: auto; position: relative; overflow: hidden;">
        <div class="modal-body">
            <style>
                .rate {
                    float: left;
                    height: 46px;
                    padding: 0 10px;
                }

                .rate:not(:checked)>input {
                    position: absolute;
                    display: none;
                }

                .rate:not(:checked)>label {
                    float: right;
                    width: 1em;
                    overflow: hidden;
                    white-space: nowrap;
                    cursor: pointer;
                    font-size: 30px;
                    color: #ccc;
                }

                .rated:not(:checked)>label {
                    float: right;
                    width: 1em;
                    overflow: hidden;
                    white-space: nowrap;
                    cursor: pointer;
                    font-size: 30px;
                    color: #ccc;
                }

                .rate:not(:checked)>label:before {
                    content: '★ ';
                }

                .rate>input:checked~label {
                    color: #ffc700;
                }

                .rate:not(:checked)>label:hover,
                .rate:not(:checked)>label:hover~label {
                    color: #deb217;
                }

                .rate>input:checked+label:hover,
                .rate>input:checked+label:hover~label,
                .rate>input:checked~label:hover,
                .rate>input:checked~label:hover~label,
                .rate>label:hover~input:checked~label {
                    color: #c59b08;
                }

                .star-rating-complete {
                    color: #c59b08;
                }

                .rating-container .form-control:hover,
                .rating-container .form-control:focus {
                    background: #fff;
                    border: 1px solid #ced4da;
                }

                .rating-container textarea:focus,
                .rating-container input:focus {
                    color: #000;
                }

                .rated {
                    float: left;
                    height: 46px;
                    padding: 0 10px;
                }

                .rated:not(:checked)>input {
                    position: absolute;
                    display: none;
                }

                .rated:not(:checked)>label {
                    float: right;
                    width: 1em;
                    overflow: hidden;
                    white-space: nowrap;
                    cursor: pointer;
                    font-size: 30px;
                    color: #ffc700;
                }

                .rated:not(:checked)>label:before {}

                .rated>input:checked~label {
                    color: #ffc700;
                }

                .rated:not(:checked)>label:hover,
                .rated:not(:checked)>label:hover~label {
                    color: #deb217;
                }

                .rated>input:checked+label:hover,
                .rated>input:checked+label:hover~label,
                .rated>input:checked~label:hover,
                .rated>input:checked~label:hover~label,
                .rated>label:hover~input:checked~label {
                    color: #c59b08;
                }
            </style>

            @if (!empty($value->star_rating))
                <div class="container"
                    style="width: 490px; height: 396px; background: linear-gradient(0deg, white 0%, white 100%), linear-gradient(0deg, rgba(255, 255, 255, 0.11) 0%, rgba(255, 255, 255, 0.11) 100%); border-radius: 28px; overflow: hidden; flex-direction: column; justify-content: flex-start; align-items: flex-end; display: inline-flex">
                    <div class="row"
                        style="align-self: stretch; height: 304px; flex-direction: column; justify-content: center; align-items: flex-end; gap: 4px; display: flex">
                        <div
                            class="col mt-4"style="align-self: stretch; height: 100px; padding-top: 32px; padding-left: 24px; padding-right: 24px; flex-direction: column; justify-content: center; align-items: flex-end; gap: 16px; display: flex">
                            <p
                                class="font-weight-bold "style="align-self: stretch; text-align: right; color: #171214; font-size: 20px; font-family: Almarai; font-weight: 700; line-height: 24px; letter-spacing: 0.50px; word-wrap: break-word">
                                Review</p>
                            <div class="form-group row">
                                <input type="hidden" name="booking_id"
                                    value="{{ $value->id }}">
                                <div class="col">
                                    <div class="rated">
                                        @for ($i = 1; $i <= $value->star_rating; $i++)
                                            <input type="radio" id="star{{ $i }}"
                                                class="rate" name="rating" value="5" />
                                            <label class="star-rating-complete"
                                                title="text">{{ $i }}
                                                stars</label>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mt-4">
                                <div class="col">
                                    <p>{{ $value->comments }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="container">
                    <div class="row">
                        <div class="col mt-4">
                            <form id="reviewForm" class="py-2 px-4"
                                action="{{ $route}}"
                                style="margin-left: -30px;margin-top: -30px;" method="POST"
                                autocomplete="off">
                                @csrf
                                <p class="font-weight-bold">Review</p>
                                <div class="form-group row">
                                    <input type="hidden" name="booking_id" value="">
                                    <div class="col">
                                        <div class="rate">
                                            <input type="radio" id="star5" class="rate"
                                                name="rating" value="5" />
                                            <label for="star5" title="text">5
                                                stars</label>
                                            <input type="radio" checked id="star4"
                                                class="rate" name="rating" value="4" />
                                            <label for="star4" title="text">4
                                                stars</label>
                                            <input type="radio" id="star3" class="rate"
                                                name="rating" value="3" />
                                            <label for="star3" title="text">3
                                                stars</label>
                                            <input type="radio" id="star2" class="rate"
                                                name="rating" value="2">
                                            <label for="star2" title="text">2
                                                stars</label>
                                            <input type="radio" id="star1" class="rate"
                                                name="rating" value="1" />
                                            <label for="star1" title="text">1
                                                star</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-4">
                                    <div class="col">

                                        <div
                                            style="margin-left: -165px;width: 442px;text-align: right;color: #171214;font-size: 20px;font-family: Almarai;font-weight: 700;line-height: 24px;letter-spacing: 0.50px;word-wrap: break-word">
                                            What do you think of the book? </div>
                                        <div
                                            style="padding-top: 16px; padding-bottom: 72px;  padding-right: 16px; border-radius: 8px; overflow: hidden;  justify-content: flex-start; align-items: flex-start; gap: 8px; display: inline-flex">

                                            <textarea class="form-control" name="comment" rows="6" placeholder="Comment" maxlength="200"
                                                style="margin-left: 3px;width: 442px;height: 136px;padding-top: 16px;padding-bottom: 72px;padding-left: 16px;padding-right: 16px;border-radius: 8px;overflow: hidden;border: 1px #DCE1E9 solid;justify-content: flex-start;align-items: flex-start;gap: 8px;display: inline-flex"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit"
                                    style=" color: white; background: #1B3764;height: 44px;width: 69px;margin-right: 10px;margin-top: -50px;"
                                    class=" btn btn-sm py-2 px-3 btn-info">Add</button>
                                <div class="mt-3 text-right"
                                    style="display: flex; align-items: center; justify-content: flex-end;">

                                    <button data-dismiss="modal" aria-label="Close"
                                        class="close"
                                        style="margin-right: -5px;margin-top:-110px;width: 69px;height: 44px;padding-left: 20px;padding-right: 65px;padding-top: 8px;padding-bottom: 8px;border-radius: 4px;border: 1px #1B3764 solid;gap: 8px;display: inline-flex;">
                                        <div
                                            style="text-align: right; color: #1B3764; font-size: 14px; font-family: Almarai; font-weight: 700; line-height: 28px; word-wrap: break-word;">
                                            Cancel</div>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
