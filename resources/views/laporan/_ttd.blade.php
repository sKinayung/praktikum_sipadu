<table style="width: 100%; margin-top: 30px;">
    <tr>
        <td style="width: 60%;"></td>
        <td class="tengah">
            {{ config('sipadu.kota') }}, {{ now()->translatedFormat('d F Y') }}<br>
            {{ config('sipadu.jabatan_pimpinan') }},
            <br><br><br><br><br>
            <strong><u>{{ config('sipadu.pimpinan') }}</u></strong><br>
            NIP. {{ config('sipadu.nip_pimpinan') }}
        </td>
    </tr>
</table>