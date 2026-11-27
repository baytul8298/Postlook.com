@extends('backend.layouts.app')

@section('content')

    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{translate('All Query')}}</h1>
            </div>

        </div>
    </div>
    <br>

    <div class="card">
            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th width="20%">{{translate('Name')}}</th>
                        <th>{{translate('Email')}}</th>
                        <th>{{translate('Phone')}}</th>
                        <th>{{translate('Message')}}</th>
                        <th class="text-right">{{translate('Options')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($querys as $key => $query)
                        <tr>
                            <td>{{ ($key+1) }}</td>
                            <td>{{ $query->fname }} {{ $query->lname }}</td>
                            <td>{{ $query->email }} </td>
                            <td>{{ $query->phone }} </td>
                            <td>{{ $query->message }} </td>

                            <td class="text-right">

                                <a href="{{route('query.delete', $query->id)}}" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-soft-danger btn-icon btn-circle btn-sm "  title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                                </a>
                            </td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
    </div>

@endsection


{{--@section('modal')--}}
{{--    @include('modals.delete_modal')--}}
{{--@endsection--}}


{{--@section('script')--}}
{{--    <script type="text/javascript">--}}

{{--        $(document).ready(function(){--}}
{{--            //$('#container').removeClass('mainnav-lg').addClass('mainnav-sm');--}}
{{--        });--}}

{{--        function update_todays_deal(el){--}}
{{--            if(el.checked){--}}
{{--                var status = 1;--}}
{{--            }--}}
{{--            else{--}}
{{--                var status = 0;--}}
{{--            }--}}
{{--            $.post('{{ route('products.todays_deal') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){--}}
{{--                if(data == 1){--}}
{{--                    AIZ.plugins.notify('success', '{{ translate('Todays Deal updated successfully') }}');--}}
{{--                }--}}
{{--                else{--}}
{{--                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}

{{--        function update_published(el){--}}
{{--            if(el.checked){--}}
{{--                var status = 1;--}}
{{--            }--}}
{{--            else{--}}
{{--                var status = 0;--}}
{{--            }--}}
{{--            $.post('{{ route('products.published') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){--}}
{{--                if(data == 1){--}}
{{--                    AIZ.plugins.notify('success', '{{ translate('Published products updated successfully') }}');--}}
{{--                }--}}
{{--                else{--}}
{{--                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}

{{--        function update_featured(el){--}}
{{--            if(el.checked){--}}
{{--                var status = 1;--}}
{{--            }--}}
{{--            else{--}}
{{--                var status = 0;--}}
{{--            }--}}
{{--            $.post('{{ route('products.featured') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){--}}
{{--                if(data == 1){--}}
{{--                    AIZ.plugins.notify('success', '{{ translate('Featured products updated successfully') }}');--}}
{{--                }--}}
{{--                else{--}}
{{--                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}

{{--        function sort_products(el){--}}
{{--            $('#sort_products').submit();--}}
{{--        }--}}

{{--    </script>--}}
{{--@endsection--}}
