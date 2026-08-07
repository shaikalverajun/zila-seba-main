<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>চাকরির আবেদন সফল - Zila Seba BD</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f9; padding: 40px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <!-- Header Banner with Brand Logo Badge -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #4f46e5 100%); padding: 40px 25px 30px 25px;">
                            <!-- Logo Badge -->
                            <div style="display: inline-block; background: #ffffff; padding: 10px 20px; border-radius: 16px; margin-bottom: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.15);">
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td valign="middle" style="padding-right: 12px;">
                                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 11px; text-align: center; line-height: 40px; color: #ffffff; font-weight: 900; font-size: 19px;">
                                                ZS
                                            </div>
                                        </td>
                                        <td valign="middle" style="text-align: left;">
                                            <span style="color: #0f172a; font-size: 20px; font-weight: 900; letter-spacing: -0.5px; display: block; line-height: 1.1;">Zila Seba <span style="color: #10b981;">BD</span></span>
                                            <span style="color: #64748b; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-top: 2px;">Digital Service Portal</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <h1 style="color: #ffffff; margin: 5px 0 0 0; font-size: 22px; font-weight: 800;">জব পোর্টাল - আবেদন নিশ্চিতকরণ</h1>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 35px;">
                            <h2 style="color: #4f46e5; margin: 0 0 15px 0; font-size: 20px; font-weight: 800;">আবেদন সফলভাবে জমা হয়েছে!</h2>

                            <p style="font-size: 16px; color: #334155; margin: 0 0 10px 0;">প্রিয় {{ $application->user->name }},</p>

                            <p style="font-size: 15px; color: #475569; line-height: 1.7; margin: 0 0 20px 0;">
                                <strong style="color: #0f172a;">{{ $application->jobPost->company_name }}</strong>-এ <strong style="color: #0f172a;">{{ $application->jobPost->title }}</strong> পদের জন্য আপনার আবেদন সফলভাবে জমা হয়েছে।
                            </p>

                            <div style="background-color: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 12px; padding: 20px; margin: 20px 0;">
                                <h3 style="margin: 0 0 12px 0; color: #4f46e5; font-size: 15px;">আবেদনের বিবরণ:</h3>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding: 5px 0; color: #475569; font-size: 14px; width: 40%;"><strong>ইমেইল:</strong></td>
                                        <td style="padding: 5px 0; color: #334155; font-size: 14px;">{{ $application->email }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 5px 0; color: #475569; font-size: 14px;"><strong>ফোন:</strong></td>
                                        <td style="padding: 5px 0; color: #334155; font-size: 14px;">{{ $application->phone }}</td>
                                    </tr>
                                    @if($application->portfolio_link)
                                    <tr>
                                        <td style="padding: 5px 0; color: #475569; font-size: 14px;"><strong>পোর্টফোলিও:</strong></td>
                                        <td style="padding: 5px 0; color: #4f46e5; font-size: 14px;"><a href="{{ $application->portfolio_link }}" style="color: #4f46e5;">{{ $application->portfolio_link }}</a></td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td style="padding: 5px 0; color: #475569; font-size: 14px;"><strong>আবেদনের তারিখ:</strong></td>
                                        <td style="padding: 5px 0; color: #334155; font-size: 14px;">{{ $application->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>

                            <p style="font-size: 14px; color: #64748b; line-height: 1.7; margin: 0;">
                                নিয়োগকর্তা আপনার আবেদন পর্যালোচনা করবেন এবং যোগ্য মনে করলে সরাসরি যোগাযোগ করবেন।
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 25px 35px; background-color: #f8fafc; border-top: 1px solid #f1f5f9; text-align: center;">
                            <p style="margin: 0 0 5px 0; color: #334155; font-size: 14px;">জেলা সেবা জব পোর্টাল ব্যবহার করার জন্য ধন্যবাদ।</p>
                            <p style="margin: 0; color: #0f172a; font-size: 14px; font-weight: 700;">Zila Seba BD Team</p>
                            <p style="margin: 8px 0 0 0; color: #94a3b8; font-size: 11px;">© {{ date('Y') }} Zila Seba BD. All rights reserved.</p>
                            <p style="margin: 4px 0 0 0; color: #94a3b8; font-size: 11px;">এটি একটি স্বয়ংক্রিয় ইমেইল, সরাসরি রিপ্লাই করবেন না।</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
