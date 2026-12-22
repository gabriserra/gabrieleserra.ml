---
# Feel free to add content and custom Front Matter to this file.
# To modify the layout, see https://jekyllrb.com/docs/themes/#overriding-theme-defaults
section: publications
layout: page
style: page
permalink: /publications/
title: Publications
---

{% assign pubs = site.publications | sort: 'date' | reverse %}

<h2 id="interest">Research topics</h2>

<p>
    My research addresses the use of virtualization and state-of-the-art features offered by hardware vendors to increase the safety and security of a system. Therefore my main interests include safe and secure cyber-physical systems, operating systems and firmware, hypervisors, and edge computing.
</p>

<h2 id="publications">Publications</h2>

<p>
    Here below you can find a (per-year) summary of articles published on international conference/workshop proceedings
    and on international journals.
    When available, you can access the preprint version or the published one.
    See also my <a href="https://scholar.google.com/citations?user=5Fdp7lcAAAAJ&amp;hl=en">Google Scholar profile</a>.
</p>

<ul class="tree-view">
    <li>List of publications</li>
    {% assign papers = pubs | where: "publication_type", "paper" %}
    {% assign paper_years = papers | group_by_exp: "paper", "paper.date | date: '%Y'" %}
    {% for year in paper_years %}
    <li>
        <details open="">
            <summary>{{ year.name }}</summary>
            <ul>
            {% for pub in year.items %}
                <li>
                    {{ pub.authors }}<br>
                    <span>
                        <b>{{ pub.title }}</b>
                        {% if pub.paper_link %}
                        [<a class="preprint" href="{{ pub.paper_link }}" target="_blank" rel="noopener">Preprint</a>]
                        {% endif %}
                        {% if pub.doi %}
                        [<a class="printed" href="{{ pub.doi }}" target="_blank" rel="noopener">Published</a>]
                        {% endif %}
                        {% if pub.video_link %}
                        [<a href="{{ pub.video_link | escape }}">Talk video</a>]
                        {% endif %}
                        {% if pub.award_candidate %}
                        [<a class="nominated" href="{{ pub.award_candidate_link }}" target="_blank" rel="noopener">Best paper candidate</a>]
                        {% endif %}
                        {% if pub.award %}
                        [<a class="awarded" href="{{ pub.award_link }}" target="_blank" rel="noopener">Best paper award</a>]
                        {% endif %}
                    </span>
                    <br>
                    {{ pub.publication_name }}
                </li>
            {% endfor %}
            </ul>

        </details>
    </li>
    {% endfor %}
</ul>

<h2 id="academic-service">Academic service</h2>

<ul>
    <li>Organizer and web chair of the <a href="https://rage-workshop.github.io/">RAGE Workshop</a>
        since its <a href="https://rage-workshop.github.io/2022/">first edition in 2022</a></li>
    <li>
        Secondary reviewer for the following conferences and workshops:
        DSD (2023), ISORC (2022), RTAS (2022), EMSOFT (2022, 2021), RTCSA (2022),
        DAC (2021), WCFS (2021), ICCPS (2020), RTSS (2019), DETECT (2019)
    </li>
    <li>
        Reviewer for international journals:
        <ul>
            <li><a href="https://www.sciencedirect.com/journal/microprocessors-and-microsystems">
                Microprocessors and Microsystems: Embedded Hardware Design (MICPRO)</a></li>
            <li><a href="https://www.springer.com/journal/11241/">
                Real-Time Systems: The International Journal of Time-Critical Computing Systems (TIME)</a></li>
            <li><a href="https://dl.acm.org/journal/tecs">
                ACM Transactions on Embedded Computing Systems (TECS)</a></li>
            <li><a href="https://www.sciencedirect.com/journal/journal-of-systems-architecture">
                Journal of Systems Architecture: Embedded Software Design (JSA)</a></li>
        </ul>
    </li>
</ul>

<h2 id="theses">Theses</h2>

<p>
    BSc, MSc and PhD terminated with the dissertation of a thesis. My Master thesis was covered by NDA agreement due to the involvement of an industrial company. Eventually, you will find it.
    PDFs and university records are linked where available.
</p>

<ul class="tree-view">
    <li>List of theses</li>
    {% assign theses = pubs | where: "publication_type", "thesis" %}
    {% assign thesis_years = theses | group_by_exp: "thesis", "thesis.date | date: '%Y'" %}
    {% for year in thesis_years %}
    <li>
        <details open="">
            <summary>{{ year.name }}</summary>
            <ul>
            {% for pub in year.items %}
                <li>
                    {{ pub.thesis }}<br>
                    <b>{{ pub.title | escape }}</b>
                    {% if pub.paper_link %}
                    [<a href="{{ pub.paper_link | relative_url }}" target="_blank" rel="noopener">PDF</a>]
                    {% endif %}
                    {% if pub.repository_link %}
                    [<a href="{{ pub.repository_link | escape }}" target="_blank" rel="noopener">University record</a>]
                    {% endif %}
                    <br>
                    {{ pub.publication_name }}
                </li>
            {% endfor %}
            </ul>
        </details>
    </li>
    {% endfor %}
</ul>