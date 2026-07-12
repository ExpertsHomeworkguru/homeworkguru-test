<div class="filters-listing">
    <div class="container">
      <ul class="clearfix">
        <li>
          <div class="switch-field">
            <input type="radio" id="all" name="listing_filter" value="all" checked>
            <label for="all">All</label>
            <input type="radio" id="popular" name="listing_filter" value="popular">
            <label for="popular">Popular</label>
            <input type="radio" id="latest" name="listing_filter" value="latest">
            <label for="latest">Latest</label>
          </div>
        </li>
        <li> <a class="btn-filter" data-toggle="collapse" href="#moreFilters" role="button" aria-expanded="false" aria-controls="moreFilters">More filters</a> </li>
      </ul>
      <div class="collapse" id="moreFilters">
        <div class="container card pt-3">
          <div class="row">
            <div class="col-md-4">
              <h3 class="heading-16">Rate</h3>
              <p class="mb-0 pt-3"> Average Price : ₹684</p>
              <p>Your maximum budget : ₹2060+</p>
              <div class="rangepricebx" data-role="page">
                <div data-role="main" class="ui-content">
                  <div data-role="rangeslider"> 
                    <!-- <label for="price-min">Price:</label> -->
                    <input type="range" name="price-min" id="price-min" value="200" min="0" max="1000">
                    <!-- <label for="price-max">Price:</label> -->
                    <input type="range" name="price-max" id="price-max" value="800" min="0" max="2060+">
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <h3 class="heading-16">Level</h3>
              <div class="form-group pt-3">
                <select class="form-control" id="exampleFormControlSelect1">
                  <option>All</option>
                  <option>Primary School 2</option>
                  <option>Primary School 3</option>
                  <option>Primary School 4</option>
                  <option>Primary School 5</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <h3 class="heading-16">Others</h3>
              <div class="clearfix pt-3 pb-4">
                <button type="button" class="btn btn-outline-primary btn-sm btn-radius mb-3 mr-2">By Webcam</button>
                <button type="button" class="btn btn-outline-primary btn-sm btn-radius mb-3">1st Class FREE!</button>
              </div>
            </div>
            <div class="modal-footer w-100">
              <button type="button" class="btn btn-secondary">Reset</button>
              <button type="button" class="btn btn-primary">Apply</button>
            </div>
          </div>
          <!-- /row --> 
        </div>
      </div>
    </div>
    <!-- /container --> 
  </div>