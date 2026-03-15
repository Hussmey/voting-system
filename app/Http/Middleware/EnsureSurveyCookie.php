<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;


class EnsureSurveyCookie
{

        public function handle($request, Closure $next)
        {
            $survey = $request->route('survey');
            $surveyId = is_object($survey) ? $survey->id : $survey;

            $cookieName = 'survey_' . $surveyId . '_uuid';

            if (!$request->cookies->has($cookieName)) {
                $uuid = Str::uuid()->toString();
                cookie()->queue(cookie($cookieName, $uuid, 60*24*365)); // سنة
            }

            return $next($request);
        }

}
