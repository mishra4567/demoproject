@extends('admin.layout.layout')
@section('page_title', 'Calender')
@section('calender_select', 'active')
@section('container')

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="overview-wrap">
                    <h2 class="title-1">calendar</h2>
                    <button class="au-btn au-btn-icon au-btn--blue" onclick="openModal()">
                        <i class="zmdi zmdi-plus"></i>add event</button>
                </div>
            </div>
        </div>
        <div class="row m-t-25">
            <div class="col-lg-9">
                <div class="au-card">
                    <div class="au-card-inner">
                        <h3 class="title-2 m-b-40">Event Calendar</h3>
                        <div id="calendar" class="calendar-container"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <!-- UPCOMING EVENTS -->
                @include('admin.component.upevent')

                <!-- CALENDAR LEGEND -->
                <div class="au-card">
                    <div class="au-card-inner">
                        <h3 class="title-2 m-b-30">Event Types</h3>
                        <div class="calendar-legend">
                            <div class="d-flex align-items-center mb-2">
                                <div class="legend-color bg-primary rounded me-2" style="width: 16px; height: 16px;"></div>
                                <span class="fs-6">Meetings</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="legend-color bg-success rounded me-2" style="width: 16px; height: 16px;"></div>
                                <span class="fs-6">Tasks</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="legend-color bg-warning rounded me-2" style="width: 16px; height: 16px;"></div>
                                <span class="fs-6">Appointments</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="legend-color bg-danger rounded me-2" style="width: 16px; height: 16px;"></div>
                                <span class="fs-6">Deadlines</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="legend-color bg-info rounded me-2" style="width: 16px; height: 16px;"></div>
                                <span class="fs-6">Presentations</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="copyright">
                    <p>Copyright © 2025 Colorlib. All rights reserved. Template by <a href="https://colorlib.com"
                            rel="nofollow" target="_blank">Colorlib</a>.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
