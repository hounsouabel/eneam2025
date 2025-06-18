@extends('layouts.master')
@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)


@extends($layout)
<!-- Single letters A-Z -->
<option value="A" {{ $default=='A' ? 'selected' : '' }}>A</option>
<option value="B" {{ $default=='B' ? 'selected' : '' }}>B</option>
<option value="C" {{ $default=='C' ? 'selected' : '' }}>C</option>
<option value="D" {{ $default=='D' ? 'selected' : '' }}>D</option>
<option value="E" {{ $default=='E' ? 'selected' : '' }}>E</option>
<option value="F" {{ $default=='F' ? 'selected' : '' }}>F</option>
<option value="G" {{ $default=='G' ? 'selected' : '' }}>G</option>
<option value="H" {{ $default=='H' ? 'selected' : '' }}>H</option>
<option value="I" {{ $default=='I' ? 'selected' : '' }}>I</option>
<option value="J" {{ $default=='J' ? 'selected' : '' }}>J</option>
<option value="K" {{ $default=='K' ? 'selected' : '' }}>K</option>
<option value="L" {{ $default=='L' ? 'selected' : '' }}>L</option>
<option value="M" {{ $default=='M' ? 'selected' : '' }}>M</option>
<option value="N" {{ $default=='N' ? 'selected' : '' }}>N</option>
<option value="O" {{ $default=='O' ? 'selected' : '' }}>O</option>
<option value="P" {{ $default=='P' ? 'selected' : '' }}>P</option>
<option value="Q" {{ $default=='Q' ? 'selected' : '' }}>Q</option>
<option value="R" {{ $default=='R' ? 'selected' : '' }}>R</option>
<option value="S" {{ $default=='S' ? 'selected' : '' }}>S</option>
<option value="T" {{ $default=='T' ? 'selected' : '' }}>T</option>
<option value="U" {{ $default=='U' ? 'selected' : '' }}>U</option>
<option value="V" {{ $default=='V' ? 'selected' : '' }}>V</option>
<option value="W" {{ $default=='W' ? 'selected' : '' }}>W</option>
<option value="X" {{ $default=='X' ? 'selected' : '' }}>X</option>
<option value="Y" {{ $default=='Y' ? 'selected' : '' }}>Y</option>
<option value="Z" {{ $default=='Z' ? 'selected' : '' }}>Z</option>