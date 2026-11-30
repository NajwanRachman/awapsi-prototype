@props(['status'])

@php
    $map = [
        'Draft' => 'bg-[#F7F6F3] text-[#555555] border-[#EAEAEA]',
        'Diajukan' => 'bg-[#FBF3DB] text-[#956400] border-[#EFE2B8]',
        'Terkirim' => 'bg-[#FBF3DB] text-[#956400] border-[#EFE2B8]',
        'Perlu Revisi' => 'bg-[#FDEBEC] text-[#9F2F2D] border-[#F5C6C7]',
        'Disetujui' => 'bg-[#E1F3FE] text-[#1F6C9F] border-[#BBE2FA]',
        'Terbit' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'Terdokumentasi' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'Dilaporkan' => 'bg-[#FBF3DB] text-[#956400] border-[#EFE2B8]',
        'Ditinjau' => 'bg-[#E1F3FE] text-[#1F6C9F] border-[#BBE2FA]',
        'Selesai' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'aktif' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'nonaktif' => 'bg-[#FDEBEC] text-[#9F2F2D] border-[#F5C6C7]',
        'tersedia' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'berhalangan' => 'bg-[#FBF3DB] text-[#956400] border-[#EFE2B8]',
        'C1' => 'bg-[#FBF3DB] text-[#956400] border-[#EFE2B8]',
        'C2' => 'bg-[#EDF3EC] text-[#346538] border-[#C8DEC4]',
        'C3' => 'bg-[#F7F6F3] text-[#555555] border-[#EAEAEA]',
    ];
    $classes = $map[$status] ?? 'bg-[#F7F6F3] text-[#555555] border-[#EAEAEA]';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-medium uppercase tracking-wider border {$classes}"]) }}>
    {{ $status }}
</span>
