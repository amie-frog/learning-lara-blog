<x-profile-sidebar>
    <div class="col-md-9 mt-4 mt-md-0">
    <div class="setting-content">
        <h4 class="text-white mb-4">Invoices</h4>
        <div class="table-responsive">
            <table class="table admin-table invoice-table">
                <thead>
                    <tr>
                        <th scope="col">Course</th>
                        <th scope="col">Access Date</th>
                        <th scope="col">Fees</th>
                        <th scope="col">Discount</th>
                        <th scope="col">Status</th>
                        <th scope="col">Left amount</th>
                        <th scope="col">Download</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @foreach($invoices as $invoice) --}}
                    <tr>
                        <td></td>
                        {{-- <td>{{ \Carbon\Carbon::parse($invoice->access_date)->format('j-n-Y') }}</td> --}}
                        <td></td>
                        <td> MMK</td>
                        <td></td>
                        {{-- <td><span class="badge {{ $invoice->status === 'paid' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($invoice->status) }}</span></td> --}}
                        <td></td>
                        <td>MMK</td>
                        {{-- <td>
                            <a href="{{ route('invoices.download', ['id' => $invoice->id, 'format' => 'pdf']) }}" class="btn btn-sm download-btn-pdf me-2">PDF</a>
                            <a href="{{ route('invoices.download', ['id' => $invoice->id, 'format' => 'png']) }}" class="btn btn-sm download-btn-png">PNG</a>
                        </td> --}}
                        <td></td>
                    </tr>
                    {{-- @endforeach --}}
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-profile-sidebar>
