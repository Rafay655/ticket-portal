@extends('layouts.error')

@php
    $rawMessage = isset($message) && $message !== '' ? trim((string) $message) : '';
    if ($rawMessage === '' && isset($exception) && $exception) {
        $rawMessage = trim((string) $exception->getMessage());
    }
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
    $displayHeading = isset($heading) && $heading !== '' ? $heading : 'Access Denied';
@endphp

@section('title', $displayHeading)
@section('code', '403')
@section('heading', $displayHeading)
@section('message', $displayMessage)
@section('detail')
    You are signed in, but your account does not have permission to access this ticket or page.
    If the ticket was escalated to another team member, or reassigned, it may no longer be available to you.
@endsection
