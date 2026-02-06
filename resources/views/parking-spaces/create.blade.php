<script src="https://maps.googleapis.com/maps/api/js?key={{$adminsetting->map_key}}&libraries=places" type="text/javascript"></script>
@extends('layouts.app', ['title' => __(' Space ')],['activePage' => 'spaces'])
@section('content')
  @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Space",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Space'
])))

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('parking-spaces.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('parking-spaces.store') }}" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="pl-lg-4">
                                <div class="form-group{{ $errors->has('spacename') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __(' SpaceName') }}</label>
                                    <input type="text" name="spacename" id="input-name" class="form-control form-control-alternative{{ $errors->has('spacename') ? ' is-invalid' : '' }}" placeholder="{{ __('Space Name') }}" value="{{ old('spacename') }}"  autofocus required>

                                    @if ($errors->has('spacename'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('spacename') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('site_code') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __(' Site Code') }}</label>
                                    <input type="text" name="site_code" id="input-name" class="form-control form-control-alternative{{ $errors->has('site_code') ? ' is-invalid' : '' }}" placeholder="{{ __('Site Code') }}" value="{{ old('site_code') }}"  autofocus required>
                                    @if ($errors->has('site_code'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('site_code') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('parking_type_id') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="parking_type_id">{{ __('Parking Type') }}</label>
                                    <select name="parking_type_id" id="parking_type_id" class="form-control">
                                        <option value="">{{ __('Select Parking Type') }}</option>
                                        @foreach ($parkingTypes as $type)
                                            <option value="{{ $type->id }}" {{ old('parking_type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('parking_type_id'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('parking_type_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('owner_id') ? ' has-danger' : '' }}">
                                    <label for="owner_id">Select Site Mnager</label>
                                    <select name="owner_id" class="form-control">
                                        <option value="">Select Site Manager</option>
                                        @foreach ($owners as $owner)
                                            <option value="{{ $owner->id }}" {{ isset($parkingSpace) && $parkingSpace->owner_id == $owner->id ? 'selected' : '' }}>
                                                {{ $owner->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group{{ $errors->has('area_manager_id') ? ' has-danger' : '' }}">
                                    <label for="area_manager_id">Select Area Manager</label>
                                    <select name="area_manager_id" class="form-control">
                                        <option value="">Select Area Manager</option>
                                        @foreach ($areaManagers as $manager)
                                            <option value="{{ $manager->id }}" {{ old('area_manager_id') == $manager->id ? 'selected' : '' }}>
                                                {{ $manager->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Description') }}</label>
                                    <input type="text" name="description" id="input-name" class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}" placeholder="{{ __('Description') }}" value="{{ old('description') }}"  autofocus required>

                                    @if ($errors->has('description'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('image') ? ' has-danger' : '' }}"">
                                    <label for="Image" class="col-form-label"> {{__('Image')}}</label>
                                    <div class="avatar-upload avatar-box avatar-box-left">
                                        <div class="avatar-edit">
                                            <input type='file' id="image" name="image" accept=".png, .jpg, .jpeg" />
                                            <label for="image"></label>
                                        </div>
                                        <div class="avatar-preview">
                                            <div id="imagePreview">
                                            </div>
                                        </div>
                                    </div>
                                    @error('image')
                                        <div class="custom_error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group{{ $errors->has('phone') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Phone Number') }}</label>
                                    <input type="text" name="phone" id="input-name" class="form-control form-control-alternative{{ $errors->has('phone') ? ' is-invalid' : '' }}" placeholder="{{ __('Phone Number') }}" value="{{ old('phone') }}"  autofocus required>
                                    @if ($errors->has('phone'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('phone') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <!--<div class="form-group{{ $errors->has('price') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Price (Per Hour)') }}</label>
                                    <input type="text" name="price" id="input-name" class="form-control form-control-alternative{{ $errors->has('price') ? ' is-invalid' : '' }}" placeholder="{{ __('Price Per Hour') }}" value="{{ old('price') }}"  autofocus required>

                                    @if ($errors->has('price'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('price') }}</strong>
                                        </span>
                                    @endif
                                </div>-->
                                <!-- <div class="form-group">
                                    <label class="form-control-label" for="input-status">{{ __('Facilities') }}</label>
                                    <select multiple class="form-control form-control-alternative" id="exampleFormControlSelect2" name="facilites[]">
                                        @foreach ( $facilites  as $facility)  
                                            <option value="{{$facility->id}}" >{{$facility->title}}</option>
                                        @endforeach
                                    </select>
                                </div> -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Facilities') }}</label>

                                    <div class="row">
                                        @foreach ($facilites as $facility)
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox" 
                                                        name="facilites[]" 
                                                        value="{{ $facility->id }}" 
                                                        id="facility_{{ $facility->id }}"
                                                        {{ in_array($facility->id, old('facilites', $selectedFacilities ?? [])) ? 'checked' : '' }}
                                                    >
                                                    <label class="form-check-label" for="facility_{{ $facility->id }}">
                                                        {{ $facility->title }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <small class="text-muted">Select one or more facilities</small>
                                </div>
                                <!--<div class="form-group{{ $errors->has('spacezone') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Space Zone') }}</label>
                                    <input type="text" name="spacezone" id="input-name" class="form-control form-control-alternative{{ $errors->has('spacezone') ? ' is-invalid' : '' }}" placeholder="{{ __('Spacezone Name') }}" value="{{ old('spacezone') }}"  autofocus required>

                                    @if ($errors->has('spacezone'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('spacezone') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('size') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Size') }}</label>
                                    <input type="number" name="size" id="input-name" class="form-control form-control-alternative{{ $errors->has('size') ? ' is-invalid' : '' }}" placeholder="{{ __('Size') }}" value="{{ old('Size') }}"  autofocus required>

                                    @if ($errors->has('spacezone'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('spacezone') }}</strong>
                                        </span>
                                    @endif
                                </div>-->
                                 <div class="form-group{{ $errors->has('address') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="input-name">{{ __('Address') }}</label>
                                    <input type="text" name="address" id="address" class="form-control form-control-alternative{{ $errors->has('address') ? ' is-invalid' : '' }}" placeholder="{{ __('Address') }}" value="{{ old('address') }}" required>

                                    @if ($errors->has('address'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('address') }}</strong>
                                        </span>
                                    @endif
                                    <div id="dvMap" style="height:350px; width: 100%;" class="mt-2"></div>
                                </div>
                               
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-name">{{ __('Lat') }}</label>
                                        <input type="text" class="form-control form-control-alternative" name="lat" id="lat">
                                    </div>
                        
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-name">{{ __('Long') }}</label>
                                        <input type="text" class="form-control form-control-alternative" name="lng" id="lng">
                                    </div>
                               
                                <div class="form-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox"  name="available" value = "1" role="switch" id="ss"   />
                                        <label class="form-check-label" for="flexSwitchCheckChecked">{{ __('Available 24 Hour')}}</label>
                                        <div class="d-flex" id="time">
                                            <div  class="col-4">
                                                <div class="form-group">
                                                    <label for="example-time-input" class="form-control-label">{{ __('Open Time')}}</label>
                                                    <input class="form-control" type="time"  id="example-time-input" name="open_time" >
                                                </div>
                                            </div>
                                            <div></div>
                                            <div  class="col-4">
                                                <div class="form-group">
                                                    <label for="example-time-input" class="form-control-label">{{ __('Close Time')}}</label>
                                                    <input class="form-control" type="time"  id="example-time-input" name="close_time" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label" for="input-status">{{ __('Offline Paymemt') }}</label>
                                    <select class="form-control form-control-alternative" name="offlinepayment">
                                        <option  class="form-control form-control-alternative" value="1">{{ __('Yes')}}</option>
                                        <option  class="form-control form-control-alternative" value="0">{{ __('No')}}</option>
                                    </select>   
                                </div>   
                                <div class="form-group">
                                    <label class="form-control-label" for="input-status">{{ __('Status') }}</label>
                                    <select class="form-control form-control-alternative" name="status">
                                        <option  class="form-control form-control-alternative" value="1">{{ __('Enable')}}</option>
                                        <option  class="form-control form-control-alternative" value="0">{{__('Disable')}}</option>
                                    </select>   
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <script>
    var markers = [
    {
        "title": 'USA',
        "lat": '40.7118',
        "lng": '-74.0062',
        "description": '40 Park Row, New York, NY 10038, USA'
    }
];
window.onload = function () {
    var mapOptions = {
        center: new google.maps.LatLng(markers[0].lat, markers[0].lng),
        zoom: 8,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    };
    var infoWindow = new google.maps.InfoWindow();
    var latlngbounds = new google.maps.LatLngBounds();
    var geocoder = geocoder = new google.maps.Geocoder();
    var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
    for (var i = 0; i < markers.length; i++) {
        var data = markers[i]
        var myLatlng = new google.maps.LatLng(data.lat, data.lng);
        var marker = new google.maps.Marker({
            position: myLatlng,
            map: map,
            title: data.title,
            draggable: true,
            animation: google.maps.Animation.DROP
        });
        (function (marker, data) {
            google.maps.event.addListener(marker, "click", function (e) {
                infoWindow.setContent(data.description);
                infoWindow.open(map, marker);
            });
            google.maps.event.addListener(marker, "dragend", function (e) {
                var lat, lng, address;
                geocoder.geocode({ 'latLng': marker.getPosition() }, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                      var lat = marker.getPosition().lat().toFixed(4);
                      var lng = marker.getPosition().lng().toFixed(4);
                        address = results[0].formatted_address;
                        $('#lat').val(lat);
		                $('#lng').val(lng);
                        $("#address").val(address);
                        // alert("Latitude: " + lat + "\nLongitude: " + lng + "\nAddress: " + address);
                    }
                });
            });
        })(marker, data);
        latlngbounds.extend(marker.position);
    }
    var bounds = new google.maps.LatLngBounds();
    map.setCenter(latlngbounds.getCenter());
    map.fitBounds(latlngbounds);
}
</script>
@endsection
<script language="JavaScript"  src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.0/jquery.min.js"></script>    
<script type="text/javascript">
    $(document).ready(function(){
            $(document).on('change','#ss',function(){
                if($(this).is(':checked')) 
                {     
                    $('#time').addClass('d-none');
                    $('#time').removeClass('d-flex');    
                }    
                else
                {
                    $('#time').removeClass('d-none');
                    $('#time').addClass('d-flex'); 
                }  
            });
    });
</script>  
