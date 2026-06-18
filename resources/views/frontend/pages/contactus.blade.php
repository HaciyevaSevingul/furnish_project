@extends('layouts.frontend') @section('content')

    <div class="untree_co-section">
        <div class="container">
            <div class="block">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-8 pb-4">
                        
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-black" for="name">Adınız</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-black" for="email">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-5">
                                <label class="text-black" for="message">Mesaj</label>
                                <textarea name="message" class="form-control" id="message" cols="30" rows="5" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary-hover-outline">Göndər</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection