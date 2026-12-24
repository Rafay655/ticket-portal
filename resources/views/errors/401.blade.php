@extends('layouts.error')

@php
    $rawMessage = isset($exception) && $exception ? trim((string) $exception->getMessage()) : '';
    $genericMessages = [
        '',
        'Unauthorized',
        'Unauthorized action.',
        'Forbidden',
        'You are not authorized to perform this action',
    ];
    $displayMessage = in_array($rawMessage, $genericMessages, true)
        ? "You don't have permission to open this page."
        : $rawMessage;
@endphp

@section('title', 'Access Restricted')
@section('code', '401')
@section('heading', 'Access Restricted')
@section('message', $displayMessage)
@section('detail')
    You are signed in, but your account does not have permission to open this ticket or page.
    If the ticket was escalated to another team member, or reassigned, it may no longer be available to you.
@endsection
